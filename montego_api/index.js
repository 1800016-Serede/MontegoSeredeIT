require('dotenv').config();
const express = require('express');
const cors = require('cors');
const helmet = require('helmet');
const fetch = (...args) => import('node-fetch').then(({ default: f }) => f(...args));
const OAuth = require('oauth-1.0a');
const crypto = require('crypto');
const admin = require('firebase-admin');
const rateLimit = require('express-rate-limit');

const app = express();
app.set('trust proxy', 1); // trust first proxy (nginx, Cloud Run, etc.)

// Support being mounted behind a proxy that forwards requests at `/api`.
// Some hosting providers (or the production site) route traffic so that the
// Node app receives paths like `/api/montego/...`. Our routes are defined at
// `/montego/...` so transparently strip a leading `/api` prefix when present.
app.use((req, res, next) => {
  if (req.url && req.url.startsWith('/api/')) {
    req.url = req.url.replace(/^\/api/, '');
  }
  next();
});

const ALLOWED_ORIGINS = (process.env.ALLOWED_ORIGINS || 'https://milesmontego.com,https://www.milesmontego.com')
  .split(',').map(o => o.trim()).filter(Boolean);

app.use(cors({
  origin: (origin, callback) => {
    // allow server-to-server (no origin) and listed origins
    if (!origin || ALLOWED_ORIGINS.includes(origin)) return callback(null, true);
    callback(new Error('Not allowed by CORS'));
  },
  methods: ['GET', 'POST', 'DELETE', 'OPTIONS'],
  allowedHeaders: ['Content-Type', 'Authorization'],
  preflightContinue: false,
  optionsSuccessStatus: 204,
}));
// helmet sets secure HTTP headers (XSS protection, no-sniff, HSTS, etc.)
// CSRF middleware is intentionally omitted: this is a stateless JSON API that
// authenticates via Bearer token (Authorization header), not cookies. Bearer
// token auth is inherently CSRF-safe because browsers never auto-attach
// Authorization headers on cross-origin requests.
app.use(helmet());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

const {
  PESAPAL_CONSUMER_KEY,
  PESAPAL_CONSUMER_SECRET,
  PESAPAL_CALLBACK_URL,
  PESAPAL_ENVIRONMENT,
  PESAPAL_IPN_ID,
  BASE_URL,
  FIREBASE_PROJECT_ID,
  FIREBASE_CLIENT_EMAIL,
  FIREBASE_PRIVATE_KEY,
  API_SECRET_KEY,
  MPESA_B2C_SHORTCODE,
  MPESA_B2C_INITIATOR_NAME,
  MPESA_B2C_SECURITY_CREDENTIAL,
  MPESA_B2C_RESULT_URL,
  MPESA_B2C_QUEUE_TIMEOUT_URL,
  MPESA_CONSUMER_KEY,
  MPESA_CONSUMER_SECRET,
  MPESA_ENVIRONMENT,
  MPESA_SHORTCODE,
  MPESA_PARTY_B,
  MPESA_PASSKEY,
  MPESA_TRANSACTION_TYPE,
  MPESA_STK_CALLBACK_URL,
} = process.env;

if (!PESAPAL_CONSUMER_KEY || !PESAPAL_CONSUMER_SECRET) {
  throw new Error('Missing Pesapal configuration. Set PESAPAL_CONSUMER_KEY and PESAPAL_CONSUMER_SECRET.');
}

// Initialize Firebase Admin SDK in a robust way. Prefer explicit service account
// environment variables, fall back to Application Default Credentials if set,
// and provide clear logging for host logs when initialization fails.
try {
  if (FIREBASE_PROJECT_ID && FIREBASE_CLIENT_EMAIL && FIREBASE_PRIVATE_KEY) {
    // Support firebase-admin v10+ (admin.credential.cert) and newer exports where
    // `cert` is exported at the top-level (admin.cert).
    const certFn = (admin && admin.credential && typeof admin.credential.cert === 'function')
      ? admin.credential.cert
      : (typeof admin.cert === 'function' ? admin.cert : null);
    if (certFn) {
      admin.initializeApp({
        credential: certFn({
          projectId: FIREBASE_PROJECT_ID,
          clientEmail: FIREBASE_CLIENT_EMAIL,
          privateKey: FIREBASE_PRIVATE_KEY.replace(/\\n/g, '\n'),
        }),
      });
      console.log('Firebase Admin initialized using service account environment variables.');
    } else {
      throw new Error('firebase-admin does not expose admin.credential.cert or admin.cert — check that dependency is installed correctly.');
    }
  } else if (process.env.GOOGLE_APPLICATION_CREDENTIALS) {
    // Let the SDK pick up ADC from the environment (useful on some hosting providers)
    admin.initializeApp();
    console.log('Firebase Admin initialized using Application Default Credentials (GOOGLE_APPLICATION_CREDENTIALS).');
  } else {
    console.error('Missing Firebase service account configuration. Set FIREBASE_PROJECT_ID, FIREBASE_CLIENT_EMAIL, and FIREBASE_PRIVATE_KEY, or set GOOGLE_APPLICATION_CREDENTIALS.');
    // Exit so the host shows a clear failure instead of returning opaque 503s.
    process.exit(1);
  }
} catch (e) {
  console.error('Failed to initialize Firebase Admin SDK:', e && e.stack ? e.stack : e);
  process.exit(1);
}

// Obtain a Firestore instance that works with both older firebase-admin and
// newer modular exports. Also ensure admin.firestore.FieldValue is available
// so the rest of the code can continue using admin.firestore.FieldValue.serverTimestamp().
let firestore;
let ordersCollection;
try {
  if (admin && typeof admin.firestore === 'function') {
    firestore = admin.firestore();
  } else {
    const { getFirestore, FieldValue: _FieldValue } = require('firebase-admin/firestore');
    firestore = getFirestore();
    // Patch admin to expose compatible shape used across this file
    admin.firestore = () => firestore;
    admin.firestore.FieldValue = _FieldValue;
  }
  ordersCollection = firestore.collection('orders');
} catch (e) {
  console.error('Failed to obtain Firestore instance:', e && e.stack ? e.stack : e);
  process.exit(1);
}

// Derive Pesapal endpoint from PESAPAL_ENVIRONMENT only — no override via PESAPAL_API_URL
// to avoid the misleading dual-config issue.
const isProduction = (PESAPAL_ENVIRONMENT || '').toLowerCase() === 'production';
const pesapalEndpoint = isProduction
  ? 'https://www.pesapal.com/API/PostPesapalDirectOrderV4'
  : 'https://demo.pesapal.com/API/PostPesapalDirectOrderV4';

const callbackUrl = PESAPAL_CALLBACK_URL || `${BASE_URL || 'https://milesmontego.com/api'}/montego/payments/pesapal/callback`;
const pesapalIpnId = PESAPAL_IPN_ID || null;

// ── Rate limiters ─────────────────────────────────────────────────────────────
const createLimiter = rateLimit({
  windowMs: 60 * 1000, // 1 minute
  max: 10,
  standardHeaders: true,
  legacyHeaders: false,
  message: { success: false, message: 'Too many requests. Please try again later.' },
});
 
const verifyLimiter = rateLimit({
  windowMs: 60 * 1000,
  max: 60,
  standardHeaders: true,
  legacyHeaders: false,
  message: { success: false, message: 'Too many requests. Please try again later.' },
});

// ── API key auth middleware ────────────────────────────────────────────────────
function requireApiKey(req, res, next) {
  if (!API_SECRET_KEY) return next();
  const auth = req.headers['authorization'] || '';
  const token = auth.startsWith('Bearer ') ? auth.slice(7) : '';
  if (token !== API_SECRET_KEY) {
    return res.status(401).json({ success: false, message: 'Unauthorized.' });
  }
  next();
}

// Accepts raw API key OR a Firebase ID token with admin claim (used by admin panel)
async function requireAdminOrApiKey(req, res, next) {
  const auth = req.headers['authorization'] || '';
  const token = auth.startsWith('Bearer ') ? auth.slice(7) : '';
  if (!token) return res.status(401).json({ success: false, message: 'Unauthorized.' });
  if (API_SECRET_KEY && token === API_SECRET_KEY) return next();
  try {
    const decoded = await admin.auth().verifyIdToken(token);
    if (decoded.admin === true) return next();
    return res.status(403).json({ success: false, message: 'Admin claim required.' });
  } catch (e) {
    return res.status(401).json({ success: false, message: 'Invalid token.' });
  }
}

// ── OAuth helpers ─────────────────────────────────────────────────────────────
function getOAuth() {
  return new OAuth({
    consumer: { key: PESAPAL_CONSUMER_KEY, secret: PESAPAL_CONSUMER_SECRET },
    // HMAC-SHA1 is required by the Pesapal OAuth 1.0a API spec — not our choice.
    signature_method: 'HMAC-SHA1',
    hash_function(base_string, key) {
      return crypto.createHmac('sha1', key).update(base_string).digest('base64');
    },
  });
}

function escapeXml(value) {
  if (!value) return '';
  return value
    .toString()
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');
}

function buildPesapalRequestData({ amount, currency, description, reference, firstName, lastName, email, phone }) {
  return `<?xml version="1.0" encoding="utf-8"?>\n<PesapalDirectOrderInfo \n    Amount="${amount.toFixed(2)}" \n    Currency="${currency}" \n    Description="${escapeXml(description)}" \n    Type="MERCHANT" \n    Reference="${escapeXml(reference)}" \n    FirstName="${escapeXml(firstName)}" \n    LastName="${escapeXml(lastName)}" \n    Email="${escapeXml(email)}" \n    PhoneNumber="${escapeXml(phone)}" \n    CallbackUrl="${escapeXml(callbackUrl)}"/>`;
}

function buildPesapalCheckoutUrl(requestDataXml) {
  const oauth = getOAuth();
  const request_data = {
    url: pesapalEndpoint,
    method: 'GET',
    data: {
      oauth_callback: callbackUrl,
      pesapal_request_data: requestDataXml,
    },
  };
  const oauthData = oauth.authorize(request_data);
  const params = new URLSearchParams({
    ...oauthData,
    oauth_callback: callbackUrl,
    pesapal_request_data: requestDataXml,
  });
  return `${pesapalEndpoint}?${params.toString()}`;
}

function parseFormBody(body) {
  if (!body) return {};
  if (typeof body === 'object') return body;
  const parsed = {};
  const params = new URLSearchParams(body);
  for (const [key, value] of params.entries()) {
    parsed[key] = value;
  }
  return parsed;
}

// ── Proxy-safe callback validation ────────────────────────────────────────────
// Instead of reconstructing the URL from req (which breaks behind a proxy),
// we validate against the known callbackUrl base path.
function validatePesapalCallback(req) {
  const params = { ...req.query, ...req.body };
  const receivedSignature = params.oauth_signature;
  if (!receivedSignature) return false;

  const filteredParams = { ...params };
  delete filteredParams.oauth_signature;

  // Use the configured callbackUrl as the canonical URL for signature verification
  // to avoid host/protocol mismatches behind reverse proxies.
  const canonicalUrl = callbackUrl;

  const requestData = {
    url: canonicalUrl,
    method: 'POST',
    data: filteredParams,
  };

  const oauth = getOAuth();
  const generated = oauth.authorize(requestData);
  return generated.oauth_signature === receivedSignature;
}

// ── Routes ────────────────────────────────────────────────────────────────────

app.post('/montego/payments/pesapal/create', requireApiKey, createLimiter, async (req, res) => {
  try {
    const payload = req.body || {};
    const orderDocId = payload.orderDocId?.toString();
    const amount = Number(payload.amount ?? 0);
    const customerName = (payload.customerName ?? 'Customer').toString();
    const userEmail = (payload.userEmail ?? '').toString();
    const phone = (payload.phone ?? '').toString();
    const items = Array.isArray(payload.items) ? payload.items : [];

    if (!orderDocId || amount <= 0) {
      return res.status(400).json({ success: false, message: 'Missing orderDocId or amount' });
    }

    const [firstName, ...rest] = customerName.split(' ');
    const lastName = rest.join(' ') || 'Customer';

    const description = items.length > 0
      ? `Orders: ${items.slice(0, 3).map((item) => item.name).join(', ')}`
      : 'Pesapal payment for Montego Foods order';

    const requestDataXml = buildPesapalRequestData({
      amount,
      currency: 'KES',
      description,
      reference: orderDocId,
      firstName,
      lastName,
      email: userEmail,
      phone,
    });

    const checkoutUrl = buildPesapalCheckoutUrl(requestDataXml);

    await ordersCollection.doc(orderDocId).set({
      pesapal_reference: orderDocId,
      pesapal_status: 'PENDING',
      pesapal_checkout_url: checkoutUrl,
      pesapal_environment: PESAPAL_ENVIRONMENT || 'production',
      pesapal_ipn_id: pesapalIpnId,
      payment_provider: 'pesapal',
      status: 'pendingPayment',
      updatedAt: admin.firestore.FieldValue.serverTimestamp(),
    }, { merge: true });

    res.json({ success: true, checkoutUrl, orderDocId });
  } catch (error) {
    console.error('Pesapal create error:', error);
    res.status(500).json({ success: false, message: 'Pesapal checkout creation failed.' });
  }
});

app.get('/montego/payments/pesapal/verify/:orderId', requireApiKey, verifyLimiter, async (req, res) => {
  try {
    const orderId = req.params.orderId;
    const orderSnapshot = await ordersCollection.doc(orderId).get();
    if (!orderSnapshot.exists) {
      return res.status(404).json({ orderId, status: 'NOT_FOUND' });
    }
    const data = orderSnapshot.data();
    const status = data?.status || 'PENDING';
    res.json({ orderId, status });
  } catch (error) {
    console.error('Pesapal verify error:', error);
    res.status(500).json({ success: false, message: 'Failed to verify Pesapal payment.' });
  }
});

// Callback is called by Pesapal directly — no API key auth, but OAuth signature validated.
app.post('/montego/payments/pesapal/callback', async (req, res) => {
  try {
    const payload = parseFormBody(req.body);
    const merchantReference = payload.pesapal_merchant_reference || payload['pesapal_merchant_reference'];
    const trackingId = payload.pesapal_transaction_tracking_id || payload['pesapal_transaction_tracking_id'];
    const paymentStatus = (payload.pesapal_payment_status || payload['pesapal_payment_status'] || '').toString().toUpperCase();

    if (!validatePesapalCallback(req)) {
      console.warn('Pesapal callback failed validation', payload);
      // Accept anyway in sandbox/demo — Pesapal demo signatures are often invalid.
      // In production, reject: return res.status(401).send('Invalid callback signature');
      if (isProduction) {
        return res.status(401).send('Invalid callback signature');
      }
    }

    if (!merchantReference) {
      console.warn('Pesapal callback missing merchant reference', payload);
      return res.status(400).send('Missing merchant reference');
    }

    const orderRef = ordersCollection.doc(merchantReference);
    const orderSnapshot = await orderRef.get();
    if (!orderSnapshot.exists) {
      console.warn('Pesapal callback received for unknown order', merchantReference);
      return res.status(404).send('Order not found');
    }

    await orderRef.set({
      pesapal_merchant_reference: merchantReference,
      pesapal_transaction_tracking_id: trackingId || null,
      pesapal_status: paymentStatus || 'COMPLETED',
      status: 'completed',
      updatedAt: admin.firestore.FieldValue.serverTimestamp(),
    }, { merge: true });

    console.log(`Pesapal order ${merchantReference} marked completed`);
    res.status(200).send('OK');
  } catch (error) {
    console.error('Pesapal callback error:', error);
    res.status(500).send('Callback processing failed');
  }
});

// ── Manually notify a rider of an assigned order ────────────────────────────
app.post('/montego/orders/notify-rider', requireAdminOrApiKey, async (req, res) => {
  try {
    const { orderId, riderId } = req.body || {};
    if (!orderId || !riderId) return res.status(400).json({ success: false, message: 'Missing orderId or riderId' });

    const [orderSnap, riderSnap] = await Promise.all([
      ordersCollection.doc(orderId).get(),
      firestore.collection('riders').doc(riderId).get(),
    ]);

    if (!orderSnap.exists) return res.status(404).json({ success: false, message: 'Order not found' });
    if (!riderSnap.exists) return res.status(404).json({ success: false, message: 'Rider not found' });

    const order = orderSnap.data();
    const rider = riderSnap.data();

    if (!rider.fcmToken) return res.json({ success: false, message: 'Rider has no FCM token' });

    const { getMessaging } = require('firebase-admin/messaging');
    await getMessaging().send({
      token: rider.fcmToken,
      notification: {
        title: '🛵 New Order Assigned!',
        body: `Order ${order.number || orderId} — ${order.address || 'Check your app'}`,
      },
      data: { orderId, type: 'new_order' },
      android: { priority: 'high' },
      apns: { payload: { aps: { sound: 'default' } } },
    });

    // Mark rider unavailable
    await firestore.collection('riders').doc(riderId).set({
      isAvailable: false,
      updatedAt: admin.firestore.FieldValue.serverTimestamp(),
    }, { merge: true });

    console.log(`Rider ${riderId} notified for order ${orderId}`);
    res.json({ success: true });
  } catch (e) {
    console.error('notify-rider error:', e);
    res.status(500).json({ success: false, message: e.message });
  }
});

// ── Auto-assign nearest available rider ─────────────────────────────────────
async function autoAssignRider(orderDocId) {
  const ridersSnap = await firestore.collection('riders')
    .where('isOnline', '==', true)
    .where('isAvailable', '==', true)
    .where('status', '==', 'approved')
    .get();

  if (ridersSnap.empty) {
    console.log(`No available riders for order ${orderDocId}`);
    return;
  }

  const orderSnap = await ordersCollection.doc(orderDocId).get();
  const order = orderSnap.data();
  const pickupLat = order?.pickupLat || -1.286389; // default Nairobi
  const pickupLng = order?.pickupLng || 36.817223;

  // Find nearest rider using Haversine distance
  let nearest = null;
  let minDist = Infinity;
  for (const doc of ridersSnap.docs) {
    const r = doc.data();
    if (!r.lat || !r.lng) continue;
    const dist = haversine(pickupLat, pickupLng, r.lat, r.lng);
    if (dist < minDist) { minDist = dist; nearest = doc; }
  }

  if (!nearest) return;

  const rider = nearest.data();
  await ordersCollection.doc(orderDocId).set({
    riderId:     nearest.id,
    driverName:  rider.name || '',
    updatedAt:   admin.firestore.FieldValue.serverTimestamp(),
  }, { merge: true });

  // Mark rider as unavailable
  await firestore.collection('riders').doc(nearest.id).set({
    isAvailable: false,
    updatedAt:   admin.firestore.FieldValue.serverTimestamp(),
  }, { merge: true });

  // Push notification to rider
  if (rider.fcmToken) {
    try {
      const { getMessaging } = require('firebase-admin/messaging');
      await getMessaging().send({
        token: rider.fcmToken,
        notification: {
          title: 'New Order Assigned!',
          body:  `Order ${order?.number || orderDocId} — ${order?.address || ''}`,
        },
        data: { orderId: orderDocId, type: 'new_order' },
        android: { priority: 'high' },
        apns: { payload: { aps: { sound: 'default' } } },
      });
    } catch (e) {
      console.error('FCM to rider failed:', e);
    }
  }

  console.log(`Order ${orderDocId} assigned to rider ${nearest.id} (${rider.name})`);
}

function haversine(lat1, lng1, lat2, lng2) {
  const R = 6371;
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLng = (lng2 - lng1) * Math.PI / 180;
  const a = Math.sin(dLat / 2) ** 2 +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLng / 2) ** 2;
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

// Trigger auto-assign when order is created or payment confirmed
app.post('/montego/orders/assign', requireApiKey, async (req, res) => {
  try {
    const { orderId } = req.body || {};
    if (!orderId) return res.status(400).json({ success: false, message: 'Missing orderId' });
    await autoAssignRider(orderId);
    res.json({ success: true });
  } catch (e) {
    console.error('Auto-assign error:', e);
    res.status(500).json({ success: false, message: 'Auto-assign failed' });
  }
});

// ── M-Pesa STK Push (C2B) ────────────────────────────────────────────────────
const mpesaStkEndpoint = (MPESA_ENVIRONMENT || '').toLowerCase() === 'sandbox'
  ? 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest'
  : 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

const mpesaStkQueryEndpoint = (MPESA_ENVIRONMENT || '').toLowerCase() === 'sandbox'
  ? 'https://sandbox.safaricom.co.ke/mpesa/stkpushquery/v1/query'
  : 'https://api.safaricom.co.ke/mpesa/stkpushquery/v1/query';



function getMpesaTimestamp() {
  return new Date().toISOString().replace(/[^0-9]/g, '').slice(0, 14);
}

function getMpesaPassword(timestamp) {
  const shortcode = MPESA_SHORTCODE || '';
  const passkey = MPESA_PASSKEY || '';
  return Buffer.from(`${shortcode}${passkey}${timestamp}`).toString('base64');
}

function normalizeMpesaPhone(phone) {
  const digits = phone.replace(/\D/g, '');
  if (digits.startsWith('0')) return '254' + digits.slice(1);
  if (digits.startsWith('+')) return digits.slice(1);
  return digits;
}

// In-memory store for pending STK requests: checkoutRequestId -> orderId
const stkPendingOrders = new Map();

app.post('/montego/payments/mpesa/create', requireApiKey, createLimiter, async (req, res) => {
  try {
    const payload = req.body || {};
    const rawPhone = (payload.customer_phone || '').toString().trim();
    const amount = Math.ceil(Number(payload.total ?? payload.amount ?? 0));
    const customerName = (payload.customer_name || 'Customer').toString();
    const userId = (payload.user_id || payload.firebase_uid || '').toString();
    const userEmail = (payload.user_email || '').toString();
    const items = Array.isArray(payload.items) ? payload.items : [];

    if (!rawPhone || amount <= 0) {
      return res.status(400).json({ success: false, message: 'Missing phone or amount' });
    }
    if (!MPESA_SHORTCODE || !MPESA_PASSKEY) {
      return res.status(500).json({ success: false, message: 'M-Pesa STK not configured on server.' });
    }

    const phone = normalizeMpesaPhone(rawPhone);
    const timestamp = getMpesaTimestamp();
    const password = getMpesaPassword(timestamp);
    const callbackUrl = MPESA_STK_CALLBACK_URL || `${BASE_URL || 'https://milesmontego.com/api'}/montego/payments/mpesa/callback`;
    const description = items.length > 0
      ? items.slice(0, 3).map(i => i.name).join(', ')
      : 'Montego Foods order';

    // Create a pending order in Firestore first
    const itemNames = items.map(i => i.name);
    const orderItems = items.map(i => ({
      name: i.name, quantity: i.quantity,
      unitPrice: i.unit_price ?? i.unitPrice ?? 0,
      addOnsTotalPerUnit: i.add_ons_total_per_unit ?? i.addOnsTotalPerUnit ?? 0,
    }));
    const orderRef = await ordersCollection.add({
      user_id: userId,
      customer_name: customerName,
      customer_phone: rawPhone,
      customer_email: userEmail,
      total: amount,
      items: itemNames,
      orderItems,
      status: 'pendingPayment',
      payment_provider: 'mpesa',
      restaurant: 'Montego Foods',
      estArrival: 'Est arrival: 45 mins',
      address: 'Delivery to saved address',
      instructions: 'Paid via M-Pesa',
      driverName: 'Not Assigned',
      driverVehicle: '',
      number: `Order #${Date.now() % 1000000}`,
      imageAsset: items[0]?.image_asset ?? items[0]?.imageAsset ?? 'assets/images/meal_placeholder.png',
      createdAt: admin.firestore.FieldValue.serverTimestamp(),
    });

    const token = await getMpesaAccessToken();
    const stkRes = await fetch(mpesaStkEndpoint, {
      method: 'POST',
      headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' },
      body: JSON.stringify({
        BusinessShortCode: MPESA_SHORTCODE,
        Password: password,
        Timestamp: timestamp,
        TransactionType: MPESA_TRANSACTION_TYPE || 'CustomerBuyGoodsOnline',
        Amount: amount,
        PartyA: phone,
        PartyB: MPESA_PARTY_B || MPESA_SHORTCODE,
        PhoneNumber: phone,
        CallBackURL: callbackUrl,
        AccountReference: orderRef.id,
        TransactionDesc: description,
      }),
    });

    const stkData = await stkRes.json();

    if (stkData.ResponseCode === '0') {
      const checkoutRequestId = stkData.CheckoutRequestID;
      stkPendingOrders.set(checkoutRequestId, orderRef.id);
      await orderRef.set({
        mpesa_checkout_request_id: checkoutRequestId,
        mpesa_merchant_request_id: stkData.MerchantRequestID,
      }, { merge: true });
      return res.json({
        success: true,
        message: 'M-Pesa STK Push sent. Check your phone.',
        data: { checkout_request_id: checkoutRequestId, order_id: orderRef.id },
      });
    }

    // STK push failed — clean up the pending order
    await orderRef.delete();
    return res.status(400).json({
      success: false,
      message: stkData.errorMessage || stkData.ResponseDescription || 'Unable to initiate payment.',
    });
  } catch (error) {
    console.error('M-Pesa STK create error:', error);
    res.status(500).json({ success: false, message: 'Unable to initiate payment.' });
  }
});

app.get('/montego/payments/mpesa/status/:checkoutRequestId', requireApiKey, verifyLimiter, async (req, res) => {
  try {
    const checkoutRequestId = req.params.checkoutRequestId;

    // First check Firestore (populated by STK callback)
    const snap = await ordersCollection
      .where('mpesa_checkout_request_id', '==', checkoutRequestId)
      .limit(1)
      .get();

    if (!snap.empty) {
      const order = snap.docs[0].data();
      const status = order.mpesa_stk_status || order.status || 'pending';
      if (status === 'completed' || order.status === 'completed') {
        return res.json({ success: true, data: { status: 'completed', message: 'Payment confirmed.', order_id: snap.docs[0].id } });
      }
      if (['cancelled', 'failed', 'expired'].includes(status)) {
        return res.json({ success: true, data: { status, message: order.mpesa_result_desc || 'Payment was not completed.' } });
      }
    }

    // Fall back to querying Safaricom directly
    if (!MPESA_SHORTCODE || !MPESA_PASSKEY) {
      return res.json({ success: true, data: { status: 'pending', message: 'Waiting for M-Pesa confirmation.' } });
    }
    const timestamp = getMpesaTimestamp();
    const password = getMpesaPassword(timestamp);
    const token = await getMpesaAccessToken();
    const queryRes = await fetch(mpesaStkQueryEndpoint, {
      method: 'POST',
      headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' },
      body: JSON.stringify({
        BusinessShortCode: MPESA_SHORTCODE,
        Password: password,
        Timestamp: timestamp,
        CheckoutRequestID: checkoutRequestId,
      }),
    });
    const queryData = await queryRes.json();
    const resultCode = queryData.ResultCode;

    if (resultCode === '0' || resultCode === 0) {
      // Mark order as completed in Firestore
      if (!snap.empty) {
        await snap.docs[0].ref.set({ status: 'completed', mpesa_stk_status: 'completed', updatedAt: admin.firestore.FieldValue.serverTimestamp() }, { merge: true });
      }
      return res.json({ success: true, data: { status: 'completed', message: 'Payment confirmed.' } });
    }
    if (resultCode === '1032' || resultCode === 1032) {
      return res.json({ success: true, data: { status: 'cancelled', message: 'Payment cancelled by user.' } });
    }
    if (resultCode === '1037' || resultCode === 1037) {
      return res.json({ success: true, data: { status: 'timed_out', message: 'M-Pesa prompt timed out.' } });
    }
    if (queryData.errorCode) {
      // Query itself failed (e.g. request still processing)
      return res.json({ success: true, data: { status: 'pending', message: 'Still waiting for M-Pesa confirmation.' } });
    }

    return res.json({ success: true, data: { status: 'pending', message: queryData.ResultDesc || 'Still waiting.' } });
  } catch (error) {
    console.error('M-Pesa STK status error:', error);
    res.status(500).json({ success: false, message: 'Unable to check payment status.' });
  }
});

app.post('/montego/payments/mpesa/resend', requireApiKey, createLimiter, async (req, res) => {
  try {
    const orderId = (req.body?.order_id || '').toString();
    if (!orderId) return res.status(400).json({ success: false, message: 'Missing order_id' });

    const orderRef = ordersCollection.doc(orderId);
    const orderSnap = await orderRef.get();
    if (!orderSnap.exists) return res.status(404).json({ success: false, message: 'Order not found' });

    const order = orderSnap.data();
    const rawPhone = (order.customer_phone || '').toString().trim();
    const amount = Math.ceil(Number(order.total || 0));

    if (!rawPhone || amount <= 0) {
      return res.status(400).json({ success: false, message: 'Order missing phone or amount' });
    }
    if (!MPESA_SHORTCODE || !MPESA_PASSKEY) {
      return res.status(500).json({ success: false, message: 'M-Pesa STK not configured on server.' });
    }

    const phone = normalizeMpesaPhone(rawPhone);
    const timestamp = getMpesaTimestamp();
    const password = getMpesaPassword(timestamp);
    const callbackUrl = MPESA_STK_CALLBACK_URL || `${BASE_URL || 'https://milesmontego.com/api'}/montego/payments/mpesa/callback`;
    const token = await getMpesaAccessToken();

    const stkRes = await fetch(mpesaStkEndpoint, {
      method: 'POST',
      headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' },
      body: JSON.stringify({
        BusinessShortCode: MPESA_SHORTCODE,
        Password: password,
        Timestamp: timestamp,
        TransactionType: MPESA_TRANSACTION_TYPE || 'CustomerBuyGoodsOnline',
        Amount: amount,
        PartyA: phone,
        PartyB: MPESA_PARTY_B || MPESA_SHORTCODE,
        PhoneNumber: phone,
        CallBackURL: callbackUrl,
        AccountReference: orderId,
        TransactionDesc: 'Montego Foods order',
      }),
    });

    const stkData = await stkRes.json();
    if (stkData.ResponseCode === '0') {
      const checkoutRequestId = stkData.CheckoutRequestID;
      stkPendingOrders.set(checkoutRequestId, orderId);
      await orderRef.set({
        mpesa_checkout_request_id: checkoutRequestId,
        mpesa_stk_status: 'pending',
        updatedAt: admin.firestore.FieldValue.serverTimestamp(),
      }, { merge: true });
      return res.json({
        success: true,
        message: 'M-Pesa STK Push resent.',
        data: { checkout_request_id: checkoutRequestId, order_id: orderId },
      });
    }

    return res.status(400).json({
      success: false,
      message: stkData.errorMessage || stkData.ResponseDescription || 'Unable to resend STK push.',
    });
  } catch (error) {
    console.error('M-Pesa STK resend error:', error);
    res.status(500).json({ success: false, message: 'Unable to resend STK push.' });
  }
});

// STK Push callback (called by Safaricom)
app.post('/montego/payments/mpesa/callback', async (req, res) => {
  try {
    const body = req.body?.Body?.stkCallback || {};
    const checkoutRequestId = body.CheckoutRequestID;
    const resultCode = body.ResultCode;
    const resultDesc = body.ResultDesc || '';

    if (!checkoutRequestId) return res.status(400).send('Missing CheckoutRequestID');

    const snap = await ordersCollection
      .where('mpesa_checkout_request_id', '==', checkoutRequestId)
      .limit(1)
      .get();

    if (snap.empty) {
      console.warn('STK callback for unknown checkout request:', checkoutRequestId);
      return res.status(200).json({ ResultCode: 0, ResultDesc: 'Accepted' });
    }

    const orderRef = snap.docs[0].ref;
    if (resultCode === 0) {
      const meta = body.CallbackMetadata?.Item || [];
      const get = (name) => meta.find(i => i.Name === name)?.Value;
      await orderRef.set({
        status: 'completed',
        mpesa_stk_status: 'completed',
        mpesa_transaction_id: get('MpesaReceiptNumber') || null,
        mpesa_amount_paid: get('Amount') || null,
        mpesa_phone_paid: get('PhoneNumber') || null,
        updatedAt: admin.firestore.FieldValue.serverTimestamp(),
      }, { merge: true });
      // Trigger auto-assign
      autoAssignRider(snap.docs[0].id).catch(e => console.error('Auto-assign after STK:', e));
    } else {
      const status = resultCode === 1032 ? 'cancelled' : resultCode === 1037 ? 'timed_out' : 'failed';
      await orderRef.set({
        mpesa_stk_status: status,
        mpesa_result_desc: resultDesc,
        updatedAt: admin.firestore.FieldValue.serverTimestamp(),
      }, { merge: true });
    }

    res.status(200).json({ ResultCode: 0, ResultDesc: 'Accepted' });
  } catch (error) {
    console.error('STK callback error:', error);
    res.status(500).json({ ResultCode: 1, ResultDesc: 'Failed' });
  }
});

const mpesaB2cEndpoint = (MPESA_ENVIRONMENT || '').toLowerCase() === 'sandbox'
  ? 'https://sandbox.safaricom.co.ke/mpesa/b2c/v1/paymentrequest'
  : 'https://api.safaricom.co.ke/mpesa/b2c/v1/paymentrequest';

const mpesaAuthEndpoint = (MPESA_ENVIRONMENT || '').toLowerCase() === 'sandbox'
  ? 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'
  : 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

async function getMpesaAccessToken() {
  const credentials = Buffer.from(`${MPESA_CONSUMER_KEY}:${MPESA_CONSUMER_SECRET}`).toString('base64');
  const res = await fetch(mpesaAuthEndpoint, {
    headers: { Authorization: `Basic ${credentials}` },
  });
  const data = await res.json();
  if (!data.access_token) throw new Error('Failed to get M-Pesa access token');
  return data.access_token;
}

// ── Refund endpoint ───────────────────────────────────────────────────────────
app.post('/montego/payments/refund', requireApiKey, async (req, res) => {
  try {
    const { orderId } = req.body || {};
    if (!orderId) return res.status(400).json({ success: false, message: 'Missing orderId' });

    const orderRef = ordersCollection.doc(orderId);
    const orderSnap = await orderRef.get();
    if (!orderSnap.exists) return res.status(404).json({ success: false, message: 'Order not found' });

    const order = orderSnap.data();
    const provider = order.payment_provider || 'mpesa';
    const amount = Number(order.total || 0);
    const phone = (order.customer_phone || '').toString().trim();

    // Guard: only refund paid orders
    const refundableStatuses = ['completed', 'preparing', 'packing'];
    if (!refundableStatuses.includes(order.status)) {
      return res.status(400).json({ success: false, message: 'Order is not in a refundable state' });
    }

    // Guard: don't double-refund
    if (order.refund_status && order.refund_status !== 'failed') {
      return res.status(400).json({ success: false, message: 'Refund already initiated' });
    }

    if (provider === 'mpesa') {
      if (!MPESA_B2C_SHORTCODE || !MPESA_B2C_INITIATOR_NAME || !MPESA_B2C_SECURITY_CREDENTIAL) {
        // B2C not configured — mark for manual refund
        await orderRef.set({
          refund_status: 'manual_required',
          refund_amount: amount,
          refund_initiated_at: admin.firestore.FieldValue.serverTimestamp(),
        }, { merge: true });
        return res.json({ success: true, message: 'Marked for manual refund', refund_status: 'manual_required' });
      }

      const token = await getMpesaAccessToken();
      const b2cRes = await fetch(mpesaB2cEndpoint, {
        method: 'POST',
        headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' },
        body: JSON.stringify({
          InitiatorName: MPESA_B2C_INITIATOR_NAME,
          SecurityCredential: MPESA_B2C_SECURITY_CREDENTIAL,
          CommandID: 'BusinessPayment',
          Amount: Math.round(amount),
          PartyA: MPESA_B2C_SHORTCODE,
          PartyB: phone,
          Remarks: `Refund for order ${orderId}`,
          QueueTimeOutURL: MPESA_B2C_QUEUE_TIMEOUT_URL,
          ResultURL: MPESA_B2C_RESULT_URL,
          Occasion: orderId,
        }),
      });

      const b2cData = await b2cRes.json();
      const conversationId = b2cData.ConversationID || b2cData.OriginatorConversationID || null;

      if (b2cData.ResponseCode === '0') {
        await orderRef.set({
          refund_status: 'processing',
          refund_amount: amount,
          refund_provider: 'mpesa_b2c',
          refund_conversation_id: conversationId,
          refund_initiated_at: admin.firestore.FieldValue.serverTimestamp(),
        }, { merge: true });
        return res.json({ success: true, message: 'Refund initiated via M-Pesa B2C', refund_status: 'processing' });
      }

      // B2C call failed — mark for manual
      await orderRef.set({
        refund_status: 'manual_required',
        refund_amount: amount,
        refund_b2c_error: b2cData,
        refund_initiated_at: admin.firestore.FieldValue.serverTimestamp(),
      }, { merge: true });
      return res.json({ success: true, message: 'B2C failed — marked for manual refund', refund_status: 'manual_required' });

    } else if (provider === 'pesapal') {
      const trackingId = order.pesapal_transaction_tracking_id;
      if (!trackingId) {
        return res.status(400).json({ success: false, message: 'No Pesapal tracking ID on order' });
      }

      // Pesapal refund API
      const pesapalRefundEndpoint = isProduction
        ? 'https://pay.pesapal.com/v3/api/Transactions/RefundRequest'
        : 'https://cybqa.pesapal.com/pesapalv3/api/Transactions/RefundRequest';

      // Get Pesapal OAuth token
      const authRes = await fetch(
        isProduction
          ? 'https://pay.pesapal.com/v3/api/Auth/RequestToken'
          : 'https://cybqa.pesapal.com/pesapalv3/api/Auth/RequestToken',
        {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({ consumer_key: PESAPAL_CONSUMER_KEY, consumer_secret: PESAPAL_CONSUMER_SECRET }),
        }
      );
      const authData = await authRes.json();
      const pesapalToken = authData.token;
      if (!pesapalToken) throw new Error('Failed to get Pesapal token for refund');

      const refundRes = await fetch(pesapalRefundEndpoint, {
        method: 'POST',
        headers: { Authorization: `Bearer ${pesapalToken}`, 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          confirmation_code: trackingId,
          merchant_reference: orderId,
          amount: amount.toFixed(2),
          username: MPESA_B2C_INITIATOR_NAME || 'montego',
          remarks: `Refund for order ${orderId}`,
        }),
      });

      const refundData = await refundRes.json();

      if (refundData.status === '200' || refundData.status === 200) {
        await orderRef.set({
          refund_status: 'processing',
          refund_amount: amount,
          refund_provider: 'pesapal',
          refund_pesapal_response: refundData,
          refund_initiated_at: admin.firestore.FieldValue.serverTimestamp(),
        }, { merge: true });
        return res.json({ success: true, message: 'Refund initiated via Pesapal', refund_status: 'processing' });
      }

      await orderRef.set({
        refund_status: 'manual_required',
        refund_amount: amount,
        refund_pesapal_error: refundData,
        refund_initiated_at: admin.firestore.FieldValue.serverTimestamp(),
      }, { merge: true });
      return res.json({ success: true, message: 'Pesapal refund failed — marked for manual refund', refund_status: 'manual_required' });
    }

    return res.status(400).json({ success: false, message: 'Unknown payment provider' });
  } catch (error) {
    console.error('Refund error:', error);
    res.status(500).json({ success: false, message: 'Refund processing failed' });
  }
});

// ── M-Pesa B2C result callback (called by Safaricom) ─────────────────────────
app.post('/montego/payments/mpesa/b2c/result', async (req, res) => {
  try {
    const result = req.body?.Result || {};
    const occasion = result.ReferenceData?.ReferenceItem?.Value || '';
    const resultCode = result.ResultCode;
    const conversationId = result.ConversationID;

    if (!occasion) return res.status(400).send('Missing occasion/orderId');

    const refundStatus = resultCode === 0 ? 'completed' : 'failed';
    await ordersCollection.doc(occasion).set({
      refund_status: refundStatus,
      refund_conversation_id: conversationId,
      refund_completed_at: admin.firestore.FieldValue.serverTimestamp(),
      ...(resultCode !== 0 && { refund_failure_reason: result.ResultDesc }),
    }, { merge: true });

    res.status(200).json({ ResultCode: 0, ResultDesc: 'Accepted' });
  } catch (error) {
    console.error('B2C result error:', error);
    res.status(500).json({ ResultCode: 1, ResultDesc: 'Failed' });
  }
});

// ── M-Pesa B2C queue timeout callback ────────────────────────────────────────
app.post('/montego/payments/mpesa/b2c/timeout', async (req, res) => {
  try {
    const result = req.body?.Result || {};
    const occasion = result.ReferenceData?.ReferenceItem?.Value || '';
    if (occasion) {
      await ordersCollection.doc(occasion).set({
        refund_status: 'manual_required',
        refund_failure_reason: 'B2C queue timeout',
        refund_completed_at: admin.firestore.FieldValue.serverTimestamp(),
      }, { merge: true });
    }
    res.status(200).json({ ResultCode: 0, ResultDesc: 'Accepted' });
  } catch (error) {
    console.error('B2C timeout error:', error);
    res.status(500).json({ ResultCode: 1, ResultDesc: 'Failed' });
  }
});

// Health endpoint — helpful for humans visiting the `/api` base path in a browser
// and for uptime checks. Returns basic runtime info.
app.get('/api', (req, res) => {
  res.json({ success: true, service: 'montego-backend', environment: PESAPAL_ENVIRONMENT || MPESA_ENVIRONMENT || 'production' });
});

// ── Rider Payout (B2C) ───────────────────────────────────────────────────────
app.post('/montego/riders/:id/payout', requireApiKey, async (req, res) => {
  try {
    const riderId = req.params.id;
    const riderRef = firestore.collection('riders').doc(riderId);
    const riderSnap = await riderRef.get();
    if (!riderSnap.exists) return res.status(404).json({ success: false, message: 'Rider not found' });

    const rider = riderSnap.data();
    const amount = Number(rider.pendingEarnings || 0);
    if (amount <= 0) return res.status(400).json({ success: false, message: 'No pending earnings' });

    const phone = (rider.phone || '').toString().trim();
    if (!phone) return res.status(400).json({ success: false, message: 'Rider has no phone number' });

    const payoutRecord = {
      amount,
      phone,
      initiatedAt: admin.firestore.FieldValue.serverTimestamp(),
    };

    // If B2C not configured, mark as manual
    if (!MPESA_B2C_SHORTCODE || !MPESA_B2C_INITIATOR_NAME || !MPESA_B2C_SECURITY_CREDENTIAL) {
      await riderRef.set({
        pendingEarnings: 0,
        lastPaidAt: admin.firestore.FieldValue.serverTimestamp(),
        lastPaidAmount: amount,
      }, { merge: true });
      await riderRef.collection('payouts').add({ ...payoutRecord, method: 'manual', status: 'manual' });
      return res.json({ success: true, method: 'manual', message: 'Marked as manually paid' });
    }

    const token = await getMpesaAccessToken();
    const b2cRes = await fetch(mpesaB2cEndpoint, {
      method: 'POST',
      headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' },
      body: JSON.stringify({
        InitiatorName: MPESA_B2C_INITIATOR_NAME,
        SecurityCredential: MPESA_B2C_SECURITY_CREDENTIAL,
        CommandID: 'BusinessPayment',
        Amount: Math.round(amount),
        PartyA: MPESA_B2C_SHORTCODE,
        PartyB: phone,
        Remarks: `Payout for rider ${riderId}`,
        QueueTimeOutURL: MPESA_B2C_QUEUE_TIMEOUT_URL,
        ResultURL: MPESA_B2C_RESULT_URL,
        Occasion: `rider_payout_${riderId}`,
      }),
    });
    const b2cData = await b2cRes.json();

    if (b2cData.ResponseCode === '0') {
      await riderRef.set({
        pendingEarnings: 0,
        lastPaidAt: admin.firestore.FieldValue.serverTimestamp(),
        lastPaidAmount: amount,
      }, { merge: true });
      await riderRef.collection('payouts').add({
        ...payoutRecord,
        method: 'mpesa_b2c',
        status: 'processing',
        conversationId: b2cData.ConversationID || null,
      });
      return res.json({ success: true, method: 'mpesa_b2c', message: 'Payout initiated via M-Pesa B2C' });
    }

    // B2C failed — mark manual
    await riderRef.collection('payouts').add({ ...payoutRecord, method: 'manual', status: 'b2c_failed', b2cError: b2cData });
    return res.json({ success: true, method: 'manual_fallback', message: 'B2C failed — use manual payout' });
  } catch (e) {
    console.error('Rider payout error:', e);
    res.status(500).json({ success: false, message: 'Payout failed' });
  }
});

// ── Mark rider as manually paid ───────────────────────────────────────────────
app.post('/montego/riders/:id/payout/manual', requireApiKey, async (req, res) => {
  try {
    const riderId = req.params.id;
    const riderRef = firestore.collection('riders').doc(riderId);
    const riderSnap = await riderRef.get();
    if (!riderSnap.exists) return res.status(404).json({ success: false, message: 'Rider not found' });

    const rider = riderSnap.data();
    const amount = Number(rider.pendingEarnings || 0);
    if (amount <= 0) return res.status(400).json({ success: false, message: 'No pending earnings' });

    await riderRef.set({
      pendingEarnings: 0,
      lastPaidAt: admin.firestore.FieldValue.serverTimestamp(),
      lastPaidAmount: amount,
    }, { merge: true });
    await riderRef.collection('payouts').add({
      amount,
      phone: rider.phone || '',
      method: 'manual',
      status: 'manual',
      initiatedAt: admin.firestore.FieldValue.serverTimestamp(),
    });
    return res.json({ success: true, message: 'Marked as manually paid' });
  } catch (e) {
    console.error('Manual payout error:', e);
    res.status(500).json({ success: false, message: 'Manual payout failed' });
  }
});

// ── Delete rider ─────────────────────────────────────────────────────────────
async function handleDeleteRider(req, res) {
  try {
    const { uid } = req.params;
    if (!uid) return res.status(400).json({ success: false, message: 'Missing uid' });
    await firestore.collection('riders').doc(uid).delete();
    try { await admin.auth().deleteUser(uid); } catch (e) {
      console.warn(`Auth delete skipped for ${uid}:`, e.message);
    }
    try {
      const bucket = admin.storage().bucket();
      await bucket.deleteFiles({ prefix: `riders/${uid}/` });
    } catch (e) {
      console.warn(`Storage delete skipped for ${uid}:`, e.message);
    }
    console.log(`Rider ${uid} deleted`);
    res.json({ success: true });
  } catch (e) {
    console.error('Delete rider error:', e);
    res.status(500).json({ success: false, message: e.message });
  }
}

app.delete('/montego/riders/:uid', requireAdminOrApiKey, handleDeleteRider);
app.post('/montego/riders/:uid/delete', requireAdminOrApiKey, handleDeleteRider);

const PORT = process.env.PORT || 3000;
app.listen(PORT, () => console.log(`Pesapal server listening on ${PORT} [${PESAPAL_ENVIRONMENT || 'production'}]`));
