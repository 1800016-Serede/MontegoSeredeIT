<?php $page = "montego-foods"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
:root {
    --mf-green:   #1F7A3D;
    --mf-green-lt:#2FA157;
    --mf-cream:   #FFF8EE;
    --mf-dark:    #1A1410;
    --mf-muted:   #7A7468;
    --mf-border:  rgba(31,122,61,.15);
}

.mf-hero {
    background: linear-gradient(135deg, var(--mf-dark) 0%, #201810 100%);
    padding: 120px 0 50px;
    border-bottom: 1px solid var(--mf-border);
}
.mf-hero h1 {
    color: #fff;
    font-weight: 800;
    letter-spacing: .5px;
}
.mf-hero h1 span { color: var(--mf-green-lt); }
.mf-hero p { color: #cfc7ba; max-width: 560px; }

.mf-tabs {
    position: sticky;
    top: 70px;
    z-index: 20;
    background: var(--mf-cream);
    border-bottom: 1px solid var(--mf-border);
    padding: 14px 0;
    overflow-x: auto;
    white-space: nowrap;
}
.mf-tab {
    display: inline-block;
    padding: 8px 18px;
    margin-right: 8px;
    border-radius: 999px;
    background: #fff;
    border: 1px solid var(--mf-border);
    color: var(--mf-dark);
    font-weight: 600;
    font-size: .9rem;
    cursor: pointer;
}
.mf-tab.active {
    background: var(--mf-green);
    color: #fff;
    border-color: var(--mf-green);
}

.mf-meal-card {
    background: #fff;
    border: 1px solid var(--mf-border);
    border-radius: 14px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform .15s ease, box-shadow .15s ease;
}
.mf-meal-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(0,0,0,.08);
}
.mf-meal-img {
    width: 100%;
    height: 170px;
    object-fit: cover;
    background: #eee;
}
.mf-meal-body { padding: 14px 16px; flex: 1; display: flex; flex-direction: column; }
.mf-meal-name { font-weight: 700; font-size: 1.02rem; margin-bottom: 2px; color: var(--mf-dark); }
.mf-meal-rest { font-size: .82rem; color: var(--mf-muted); margin-bottom: 8px; }
.mf-meal-desc { font-size: .85rem; color: var(--mf-muted); flex: 1; margin-bottom: 10px; }
.mf-meal-footer { display: flex; align-items: center; justify-content: space-between; }
.mf-meal-price { font-weight: 800; color: var(--mf-green); font-size: 1.05rem; }
.mf-add-btn {
    background: var(--mf-green);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 7px 14px;
    font-weight: 600;
    font-size: .85rem;
}
.mf-add-btn:hover { background: var(--mf-green-lt); }

.mf-cart-fab {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 1050;
    background: var(--mf-green);
    color: #fff;
    border-radius: 999px;
    padding: 14px 22px;
    font-weight: 700;
    box-shadow: 0 8px 22px rgba(0,0,0,.25);
    display: none;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    border: none;
}
.mf-cart-fab.show { display: flex; }
.mf-cart-badge {
    background: #fff;
    color: var(--mf-green);
    border-radius: 999px;
    padding: 1px 8px;
    font-size: .8rem;
}

.mf-drawer-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,.45);
    z-index: 1060; display: none;
}
.mf-drawer-overlay.show { display: block; }
.mf-drawer {
    position: fixed; top: 0; right: -420px; width: 100%; max-width: 420px; height: 100%;
    background: #fff; z-index: 1070; transition: right .25s ease;
    display: flex; flex-direction: column;
}
.mf-drawer.show { right: 0; }
.mf-drawer-header { padding: 18px 20px; border-bottom: 1px solid var(--mf-border); display: flex; justify-content: space-between; align-items: center; }
.mf-drawer-items { flex: 1; overflow-y: auto; padding: 16px 20px; }
.mf-drawer-footer { padding: 16px 20px; border-top: 1px solid var(--mf-border); }
.mf-cart-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f2f2f2; }
.mf-qty-btn { width: 26px; height: 26px; border-radius: 6px; border: 1px solid var(--mf-border); background: #fff; }

.mf-checkout-modal .modal-content { border-radius: 14px; }
</style>

<section class="mf-hero">
    <div class="container">
        <h1 class="display-5">Montego <span>Foods</span></h1>
        <p class="fs-18">Fresh meals, quick delivery — order straight from Miles Montego.</p>
    </div>
</section>

<div class="mf-tabs">
    <div class="container">
        <span class="mf-tab active" data-category="all">All</span>
        @foreach($categories as $category)
            <span class="mf-tab" data-category="{{ $category }}">{{ $category }}</span>
        @endforeach
    </div>
</div>

<section class="py-4">
    <div class="container">
        <div class="row g-4" id="mf-meal-grid">
            @forelse($meals as $meal)
                <div class="col-xl-3 col-lg-4 col-md-6 mf-meal-item" data-category="{{ $meal->category }}">
                    <div class="mf-meal-card">
                        <img class="mf-meal-img"
                             src="{{ $meal->image_url ?: asset('build/img/food/placeholder.jpg') }}"
                             alt="{{ $meal->name }}"
                             onerror="this.src='{{ asset('build/img/food/placeholder.jpg') }}'">
                        <div class="mf-meal-body">
                            <div class="mf-meal-name">{{ $meal->name }}</div>
                            @if($meal->restaurant)
                                <div class="mf-meal-rest">{{ $meal->restaurant }}</div>
                            @endif
                            @if($meal->description)
                                <div class="mf-meal-desc">{{ \Illuminate\Support\Str::limit($meal->description, 80) }}</div>
                            @endif
                            <div class="mf-meal-footer">
                                <span class="mf-meal-price">KES {{ number_format($meal->price, 0) }}</span>
                                <button type="button" class="mf-add-btn"
                                    @php
                                        $mealData = [
                                            'id' => $meal->id,
                                            'name' => $meal->name,
                                            'price' => (float) $meal->price,
                                            'customization_groups' => $meal->customization_groups ?? [],
                                        ];
                                    @endphp
                                    data-meal='{{ json_encode($mealData) }}'>
                                    Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No meals available right now — check back soon.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Cart FAB -->
<button type="button" class="mf-cart-fab" id="mf-cart-fab">
    <i class="ti ti-shopping-cart"></i>
    View cart
    <span class="mf-cart-badge" id="mf-cart-count">0</span>
</button>

<!-- Cart Drawer -->
<div class="mf-drawer-overlay" id="mf-drawer-overlay"></div>
<div class="mf-drawer" id="mf-drawer">
    <div class="mf-drawer-header">
        <h5 class="mb-0">Your order</h5>
        <button type="button" class="btn-close" id="mf-drawer-close"></button>
    </div>
    <div class="mf-drawer-items" id="mf-drawer-items">
        <p class="text-muted" id="mf-empty-cart">Your cart is empty.</p>
    </div>
    <div class="mf-drawer-footer">
        <div class="d-flex justify-content-between mb-3">
            <strong>Total</strong>
            <strong id="mf-cart-total">KES 0</strong>
        </div>
        <button type="button" class="btn w-100" style="background:var(--mf-green);color:#fff;" id="mf-checkout-btn">
            Checkout
        </button>
    </div>
</div>

<!-- Checkout Modal -->
<div class="modal fade mf-checkout-modal" id="mfCheckoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Checkout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="mf-checkout-form">
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" class="form-control" name="customer_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">M-Pesa phone number</label>
                        <input type="tel" class="form-control" name="customer_phone" placeholder="2547XXXXXXXX" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (optional)</label>
                        <input type="email" class="form-control" name="customer_email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes (optional)</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                    <div id="mf-checkout-status" class="small text-muted"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background:var(--mf-green);color:#fff;" id="mf-pay-btn">
                    Pay with M-Pesa
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ---------- Category tabs ----------
    document.querySelectorAll('.mf-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.mf-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const cat = this.dataset.category;
            document.querySelectorAll('.mf-meal-item').forEach(item => {
                item.style.display = (cat === 'all' || item.dataset.category === cat) ? '' : 'none';
            });
        });
    });

    // ---------- Cart state (in-memory, no persistence assumed needed for a food-order flow) ----------
    let cart = []; // { id, name, price, qty }

    function findCartItem(id) {
        return cart.find(i => i.id === id);
    }

    function addToCart(meal) {
        const existing = findCartItem(meal.id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ id: meal.id, name: meal.name, price: meal.price, qty: 1 });
        }
        renderCart();
    }

    function changeQty(id, delta) {
        const item = findCartItem(id);
        if (!item) return;
        item.qty += delta;
        if (item.qty <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
        renderCart();
    }

    function cartTotal() {
        return cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
    }

    function cartCount() {
        return cart.reduce((sum, i) => sum + i.qty, 0);
    }

    function renderCart() {
        const fab = document.getElementById('mf-cart-fab');
        const countEl = document.getElementById('mf-cart-count');
        const itemsEl = document.getElementById('mf-drawer-items');
        const totalEl = document.getElementById('mf-cart-total');
        const emptyEl = document.getElementById('mf-empty-cart');

        countEl.textContent = cartCount();
        fab.classList.toggle('show', cartCount() > 0);
        totalEl.textContent = 'KES ' + cartTotal().toLocaleString();

        itemsEl.innerHTML = '';
        if (cart.length === 0) {
            itemsEl.appendChild(emptyEl);
            return;
        }

        cart.forEach(item => {
            const row = document.createElement('div');
            row.className = 'mf-cart-item';
            row.innerHTML = `
                <div>
                    <div class="fw-semibold">${item.name}</div>
                    <div class="small text-muted">KES ${item.price.toLocaleString()} each</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="mf-qty-btn" data-action="dec" data-id="${item.id}">-</button>
                    <span>${item.qty}</span>
                    <button type="button" class="mf-qty-btn" data-action="inc" data-id="${item.id}">+</button>
                </div>
            `;
            itemsEl.appendChild(row);
        });
    }

    document.getElementById('mf-drawer-items').addEventListener('click', function (e) {
        const btn = e.target.closest('.mf-qty-btn');
        if (!btn) return;
        const id = parseInt(btn.dataset.id, 10);
        changeQty(id, btn.dataset.action === 'inc' ? 1 : -1);
    });

    document.querySelectorAll('.mf-add-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const meal = JSON.parse(this.dataset.meal);
            // NOTE: customization_groups are ignored in this first version —
            // if a meal requires selecting options before adding to cart,
            // that UI (radio/checkbox groups per group.title) needs to be
            // added here before calling addToCart().
            addToCart(meal);
        });
    });

    // ---------- Drawer open/close ----------
    const drawer = document.getElementById('mf-drawer');
    const overlay = document.getElementById('mf-drawer-overlay');

    function openDrawer() {
        drawer.classList.add('show');
        overlay.classList.add('show');
    }
    function closeDrawer() {
        drawer.classList.remove('show');
        overlay.classList.remove('show');
    }

    document.getElementById('mf-cart-fab').addEventListener('click', openDrawer);
    document.getElementById('mf-drawer-close').addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);

    // ---------- Checkout ----------
    const checkoutModalEl = document.getElementById('mfCheckoutModal');
    const checkoutModal = new bootstrap.Modal(checkoutModalEl);

    document.getElementById('mf-checkout-btn').addEventListener('click', function () {
        if (cart.length === 0) return;
        closeDrawer();
        checkoutModal.show();
    });

    document.getElementById('mf-pay-btn').addEventListener('click', function () {
        const form = document.getElementById('mf-checkout-form');
        const statusEl = document.getElementById('mf-checkout-status');

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const fd = new FormData(form);
        const payload = {
            customer_name: fd.get('customer_name'),
            customer_email: fd.get('customer_email') || null,
            customer_phone: fd.get('customer_phone'),
            item_count: cartCount(),
            total: cartTotal(),
            items: cart.map(i => ({ id: i.id, name: i.name, price: i.price, quantity: i.qty })),
            notes: fd.get('notes') || null,
        };

        statusEl.textContent = 'Placing your order...';

        fetch('{{ url("/api/montego/orders") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify(payload),
        })
        .then(r => r.json())
        .then(orderRes => {
            if (!orderRes.success) {
                statusEl.textContent = orderRes.message || 'Could not place order.';
                throw new Error('order failed');
            }

            const orderId = orderRes.data.id;
            statusEl.textContent = 'Order placed. Requesting M-Pesa payment...';

            // NOTE: verify these field names against
            // Api\MontegoMpesaPaymentController@create — adjust if it
            // expects different keys (e.g. "order_id" vs "montego_order_id").
            return fetch('{{ url("/api/montego/payments/mpesa/create") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    order_id: orderId,
                    phone: payload.customer_phone,
                }),
            });
        })
        .then(r => r.json())
        .then(payRes => {
            if (!payRes.success) {
                statusEl.textContent = payRes.message || 'Payment request failed.';
                return;
            }
            statusEl.textContent = 'Check your phone to complete the M-Pesa payment.';
            pollPaymentStatus(payRes.data.checkout_request_id || payRes.checkout_request_id);
        })
        .catch(() => {
            // status already set above for handled failures
        });
    });

    function pollPaymentStatus(checkoutRequestId) {
        if (!checkoutRequestId) return;
        const statusEl = document.getElementById('mf-checkout-status');
        let attempts = 0;

        const interval = setInterval(() => {
            attempts += 1;
            fetch('{{ url("/api/montego/payments/mpesa/status") }}/' + checkoutRequestId, {
                headers: { 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(res => {
                const status = res.data?.payment_status || res.status;
                if (status === 'completed' || status === 'success') {
                    clearInterval(interval);
                    statusEl.textContent = 'Payment received! Your order is being prepared.';
                    cart = [];
                    renderCart();
                    setTimeout(() => checkoutModal.hide(), 2000);
                } else if (status === 'failed' || status === 'cancelled') {
                    clearInterval(interval);
                    statusEl.textContent = 'Payment was not completed. You can try again.';
                }
            })
            .catch(() => {});

            if (attempts > 20) clearInterval(interval); // ~60s timeout
        }, 3000);
    }

    renderCart();
});
</script>
@endpush
