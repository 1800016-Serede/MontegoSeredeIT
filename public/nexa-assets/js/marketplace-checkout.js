// marketplace-checkout.js
// Exact Themacphinas activateButtonLoader / deactivateButtonLoader pattern
// NOTE: This script assumes the checkout button uses onclick="mpSubmitOrder(this)".


function activateButtonLoader(el) {
    el.disabled = true;
    el.querySelector('.btn-text').classList.add('d-none');
    el.querySelector('.btn-loader').classList.remove('d-none');
}

function deactivateButtonLoader(el) {
    el.disabled = false;
    el.querySelector('.btn-text').classList.remove('d-none');
    el.querySelector('.btn-loader').classList.add('d-none');
}

// Notification helper (replaces AIZ.plugins.notify)
function mpNotify(type, msg) {
    var n = document.createElement('div');
    var bg = type === 'danger' ? '#d43533' : (type === 'success' ? '#28a745' : '#0080fe');
    n.style.cssText = 'position:fixed;top:20px;right:20px;z-index:99999;background:' + bg +
        ';color:#fff;padding:12px 20px;border-radius:6px;font-size:14px;font-weight:600;' +
        'box-shadow:0 4px 12px rgba(0,0,0,.2);max-width:340px;line-height:1.5;';
    n.textContent = msg;
    document.body.appendChild(n);
    setTimeout(function () { if (n.parentNode) n.parentNode.removeChild(n); }, 4000);
}

// submitOrder — exact Themacphinas submitOrder(el) pattern
function mpSubmitOrder(el) {
    activateButtonLoader(el);

    // 1. Agree check (exact Themacphinas)
    if (!document.getElementById('mp-agree').checked) {
        mpNotify('danger', 'You need to agree with our policies.');
        deactivateButtonLoader(el);
        return;
    }

    // 2. Shipping validation
    if (!validateShipping()) {
        mpNotify('danger', 'Please fill in all mandatory shipping fields!');
        deactivateButtonLoader(el);
        return;
    }

    // 3. Payment method check
    var payEl = document.querySelector('input[name="payment_option"]:checked');
    var pay = payEl ? payEl.value : '';
    if (!pay) {
        mpNotify('danger', 'Please select a payment method.');
        deactivateButtonLoader(el);
        return;
    }

    // 4. Dispatch per payment method (exact Themacphinas dispatch logic)
    if (pay === 'mpesa') {
        mpProcessMpesa(el);
    } else if (pay === 'stripe' || pay === 'card') {
        mpProcessStripe(el);
    } else if (pay === 'paypal') {
        mpProcessPaypal(el);
    } else if (pay === 'flutterwave') {
        mpProcessFlutterwave(el);
    } else {
        // cash_on_delivery, bank_transfer — complete immediately
        mpCompleteOrder(el);
    }
}

// ── M-Pesa STK Push ──────────────────────────────────────────────────────────
function mpProcessMpesa(el) {
    var phoneEl = document.querySelector('[name="mpesa_phone"]');
    var phone = phoneEl ? phoneEl.value.trim() : '';
    if (!phone || phone.length < 9) {
        mpNotify('danger', 'Please enter a valid M-Pesa phone number.');
        deactivateButtonLoader(el);
        return;
    }
    var total = mpGetOrderTotal();
    var kes = Math.round(total * 129);

    // Update M-Pesa field to show waiting state
    var mf = document.getElementById('mp-mpesa-fields');
    if (mf) {
        mf.innerHTML =
            '<div class="text-center py-3">' +
                '<div class="spinner-border text-success mb-2" style="width:2rem;height:2rem;"></div>' +
                '<p class="fs-14 mb-1 fw-600">Payment Request Initiated!</p>' +
                '<p class="fs-13 text-secondary mb-1">Check your phone for the M-Pesa prompt.<br>Enter your M-Pesa PIN to complete payment.</p>' +
                '<p class="fs-14 fw-700" style="color:#4caf50;">KSh ' + kes.toLocaleString() + '</p>' +
            '</div>';
    }

    var csrf = mpCsrf();
    fetch(window.MP_ROUTES.mpesa_create, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ phone: '254' + phone, amount: kes, reference: 'MP-MARKET-' + Date.now() })
    })
    .then(function (r) { return r.json(); })
    .then(function (d) {
        if (d.CheckoutRequestID || d.checkout_id || d.success) {
            mpPollMpesa(el, d.CheckoutRequestID || d.checkout_id || '', 0);
        } else {
            mpNotify('danger', d.message || 'STK push failed. Please try again.');
            deactivateButtonLoader(el);
        }
    })
    .catch(function () {
        mpNotify('danger', 'Network error. Please try again.');
        deactivateButtonLoader(el);
    });
}

function mpPollMpesa(el, checkoutId, attempts) {
    if (attempts >= 12) { // 60 seconds timeout
        mpNotify('danger', 'Payment timeout. Please try again.');
        deactivateButtonLoader(el);
        return;
    }
    var csrf = mpCsrf();
    setTimeout(function () {
        fetch(window.MP_ROUTES.mpesa_query, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ checkout_request_id: checkoutId })
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.ResultCode === '0' || d.status === 'completed' || d.paid) {
                mpCompleteOrder(el);
            } else if (d.ResultCode === '1032' || d.status === 'cancelled') {
                mpNotify('danger', 'Payment cancelled. Please try again.');
                deactivateButtonLoader(el);
            } else {
                mpPollMpesa(el, checkoutId, attempts + 1);
            }
        })
        .catch(function () { mpPollMpesa(el, checkoutId, attempts + 1); });
    }, 5000);
}

// ── Stripe ────────────────────────────────────────────────────────────────────
function mpProcessStripe(el) {
    var total = mpGetOrderTotal();
    var csrf = mpCsrf();
    fetch(window.MP_ROUTES.stripe_create, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ amount: Math.round(total * 100), currency: 'usd', description: 'Milestour Marketplace Order' })
    })
    .then(function (r) { return r.json(); })
    .then(function (d) {
        if (d.url) {
            window.location.href = d.url;
        } else if (d.client_secret) {
            mpCompleteOrder(el);
        } else {
            mpNotify('danger', d.message || 'Card payment error. Please try again.');
            deactivateButtonLoader(el);
        }
    })
    .catch(function () { mpNotify('danger', 'Network error. Please try again.'); deactivateButtonLoader(el); });
}

// ── PayPal ────────────────────────────────────────────────────────────────────
function mpProcessPaypal(el) {
    var total = mpGetOrderTotal();
    var csrf = mpCsrf();
    fetch(window.MP_ROUTES.paypal_create, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ amount: total.toFixed(2), currency: 'USD' })
    })
    .then(function (r) { return r.json(); })
    .then(function (d) {
        if (d.url || d.approval_url) {
            window.location.href = d.url || d.approval_url;
        } else {
            mpNotify('danger', d.message || 'PayPal error. Please try again.');
            deactivateButtonLoader(el);
        }
    })
    .catch(function () { mpNotify('danger', 'Network error. Please try again.'); deactivateButtonLoader(el); });
}

// ── Flutterwave ───────────────────────────────────────────────────────────────
function mpProcessFlutterwave(el) {
    var total = mpGetOrderTotal();
    var csrf = mpCsrf();
    fetch(window.MP_ROUTES.flutterwave_init, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ amount: total.toFixed(2), currency: 'USD' })
    })
    .then(function (r) { return r.json(); })
    .then(function (d) {
        if (d.url || d.link) {
            window.location.href = d.url || d.link;
        } else {
            mpNotify('danger', d.message || 'Flutterwave error. Please try again.');
            deactivateButtonLoader(el);
        }
    })
    .catch(function () { mpNotify('danger', 'Network error. Please try again.'); deactivateButtonLoader(el); });
}

// ── Complete Order (COD / Bank Transfer / after payment confirmed) ─────────────
function mpCompleteOrder(el) {
    var pm = document.getElementById('mp-proc-modal');
    if (pm) pm.style.display = 'flex';

    setTimeout(function () {
        if (pm) pm.style.display = 'none';

        var ref = 'MP-' + Date.now().toString(36).toUpperCase().slice(-8);
        var refEl = document.getElementById('success-order-ref');
        if (refEl) refEl.textContent = ref;

        // Important: the Blade page uses fixed localStorage keys
        localStorage.removeItem('mp_cart');
        localStorage.removeItem('mp_coupon');

        var sm = document.getElementById('mp-order-success-modal');
        if (sm) sm.style.display = 'flex';

        // restore button state
        deactivateButtonLoader(el);
    }, 1200);
}


// ── Helpers ───────────────────────────────────────────────────────────────────
function mpGetOrderTotal() {
    var cart = (function () { try { return JSON.parse(localStorage.getItem(window.MP_CART_KEY || 'mp_cart') || '[]'); } catch (e) { return []; } })();
    var coupon = (function () { try { return JSON.parse(localStorage.getItem(window.MP_COUPON_KEY || 'mp_coupon') || 'null'); } catch (e) { return null; } })();
    var sub = cart.reduce(function (s, i) { return s + i.price * i.qty; }, 0);
    var disc = coupon ? Math.min(coupon.discount, sub) : 0;
    return Math.max(0, sub - disc);
}

function mpCsrf() {
    var el = document.querySelector('meta[name="csrf-token"]');
    return el ? el.content : '';
}
