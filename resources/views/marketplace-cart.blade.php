@extends('layout.mainlayout')

@push('styles')
<link rel="stylesheet" href="{{ asset('nexa-assets/css/vendors.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/aiz-core.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/custom-style.css') }}">
<style>
.mp-cart-page { background:#f5f5f8; padding-top:90px; padding-bottom:60px; min-height:80vh; }

/* ── aiz-checkbox ── */
.aiz-checkbox{ display:inline-flex; align-items:center; cursor:pointer; gap:8px; user-select:none; }
.aiz-checkbox input[type=checkbox]{ display:none; }
.aiz-square-check{ width:18px; height:18px; border:2px solid #dfdfe6; border-radius:3px; flex-shrink:0;
    display:inline-flex; align-items:center; justify-content:center; transition:.15s; background:#fff; }
.aiz-checkbox input:checked ~ .aiz-square-check{ background:var(--primary,#d43533); border-color:var(--primary,#d43533); }
.aiz-checkbox input:checked ~ .aiz-square-check::after{ content:''; display:block; width:4px; height:8px;
    border:2px solid #fff; border-top:0; border-left:0; transform:rotate(45deg) translateY(-1px); }

/* ── qty ── */
.mp-qty-ctrl{ display:inline-flex; align-items:center; border:1px solid #dfdfe6; border-radius:4px; overflow:hidden; }
.mp-qty-ctrl button{ background:#f5f5f8; border:0; width:30px; height:30px; font-size:16px; cursor:pointer; color:#292933; transition:.15s; }
.mp-qty-ctrl button:hover{ background:#e8e8e8; }
.mp-qty-ctrl input{ width:38px; text-align:center; border:0; border-left:1px solid #dfdfe6; border-right:1px solid #dfdfe6;
    font-size:13px; font-weight:600; outline:none; height:30px; }

/* ── summary card (exact Themacphinas card look) ── */
.mp-summary-card{ background:#fff; border:1px solid #e8e8e8; border-radius:0; }
.mp-summary-card .card-header{ background:#fff; border-bottom:0; padding:16px 16px 4px; }
.mp-summary-card .card-body{ padding:8px 16px 20px; }
.summary-stat{ display:flex; align-items:center; justify-content:space-between; padding:8px; }
.summary-table th,.summary-table td{ font-size:14px; padding:6px 0; border-top:0 !important; color:#292933; }
.summary-table th{ font-weight:400; }
.summary-table .total th{ font-weight:700; font-size:14px; text-transform:uppercase; padding-top:12px; }
.summary-table .total td{ font-weight:700; font-size:16px; color:var(--primary,#d43533); padding-top:12px; }

/* ── coupon ── */
.coupon-input{ border-radius:0 !important; font-size:14px; }
.coupon-btn{ border-radius:0 !important; background:var(--primary,#d43533); border-color:var(--primary,#d43533);
    color:#fff; font-size:14px; font-weight:700; white-space:nowrap; }
.coupon-btn:hover{ opacity:.85; color:#fff; }
.coupon-discount-row td{ color:var(--primary,#d43533); font-weight:600; }

/* ── loading bar ── */
.loading-bar{ height:4px; background:#e8e8e8; border-radius:4px; overflow:hidden; position:relative; margin:12px auto 0; }
.loading-bar::after{ content:''; position:absolute; left:-40%; width:40%; height:100%;
    background:var(--primary,#d43533); border-radius:4px; animation:loadbar 1.4s ease-in-out infinite; }
@keyframes loadbar{ 0%{left:-40%}100%{left:100%} }

/* ── empty ── */
.mp-cart-empty{ text-align:center; padding:60px 20px; }
</style>
@endpush

@section('content')
<div class="mp-cart-page">
<div class="container">

    {{-- breadcrumb --}}
    <nav class="mb-3">
        <ol class="breadcrumb bg-transparent p-0 m-0" style="font-size:12px;">
            <li class="breadcrumb-item"><a href="{{ route('marketplace') }}" class="text-secondary">Marketplace</a></li>
            <li class="breadcrumb-item active text-dark">Cart</li>
        </ol>
    </nav>

    <div class="row">

        {{-- ── LEFT: items ── --}}
        <div class="col-lg-8">
            <div class="bg-white p-3 p-lg-4 text-left">

                {{-- select-all --}}
                <div class="form-group mb-2 border-bottom pb-3">
                    <label class="aiz-checkbox">
                        <input type="checkbox" id="mp-check-all" checked>
                        <span class="fs-14 text-secondary">Select All (<span id="mp-total-count">0</span>)</span>
                        <span class="aiz-square-check"></span>
                    </label>
                </div>

                {{-- items list --}}
                <ul class="list-group list-group-flush" id="mp-cart-list"></ul>

                {{-- empty --}}
                <div id="mp-cart-empty" class="mp-cart-empty" style="display:none;">
                    <i class="las la-frown" style="font-size:48px;color:#dfdfe6;"></i>
                    <h3 class="h4 fw-700 mt-3">Your Cart is empty</h3>
                    <p class="text-secondary mb-4">Browse our marketplace and add something great.</p>
                    <a href="{{ route('marketplace') }}" class="btn fw-700 px-4 py-2 text-white rounded-1" style="background:var(--primary,#d43533);">Shop Now</a>
                </div>
            </div>
        </div>

        {{-- ── RIGHT: Order Summary (exact Themacphinas cart_summary) ── --}}
        <div class="col-lg-4 mt-4 mt-lg-0" id="mp-summary-col">
            <div class="mp-summary-card card rounded-0 border">

                <div class="card-header pt-4 pb-1 border-bottom-0">
                    <h3 class="fs-16 fw-700 mb-0">Order Summary</h3>
                </div>

                <div class="card-body pt-2">

                    {{-- Total Products + Total Clubpoint (exact Themacphinas two-col layout) --}}
                    <div class="row gutters-5 mb-2">
                        <div class="col-6">
                            <div class="summary-stat" style="background:var(--primary,#d43533);">
                                <span class="fs-13 text-white">Total Products</span>
                                <span class="fs-13 fw-700 text-white" id="mp-stat-products">00</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="summary-stat" style="background:#6c757d;">
                                <span class="fs-13 text-white">Total Clubpoint</span>
                                <span class="fs-13 fw-700 text-white" id="mp-stat-points">00</span>
                            </div>
                        </div>
                    </div>

                    {{-- summary table --}}
                    <table class="table summary-table my-3">
                        <tfoot>
                            <tr class="cart-subtotal">
                                <th>Subtotal (<span id="mp-sub-count">00</span> Products)</th>
                                <td class="text-right" id="mp-subtotal">$0.00</td>
                            </tr>
                            <tr class="cart-tax">
                                <th>Tax</th>
                                <td class="text-right" id="mp-tax">$0.00</td>
                            </tr>
                            <tr class="cart-shipping">
                                <th>Total Shipping</th>
                                <td class="text-right text-secondary" style="font-size:12px;">Calculated at checkout</td>
                            </tr>
                            <tr class="coupon-discount-row" id="mp-coupon-row" style="display:none;">
                                <th class="fw-600" style="color:var(--primary,#d43533);">Coupon Discount</th>
                                <td class="text-right fw-700" id="mp-coupon-discount" style="color:var(--primary,#d43533);">-$0.00</td>
                            </tr>
                            <tr class="cart-total total">
                                <th>Total</th>
                                <td class="text-right" id="mp-total">$0.00</td>
                            </tr>
                        </tfoot>
                    </table>

                    {{-- Coupon system (exact Themacphinas structure) --}}
                    <div class="mt-3" id="mp-coupon-apply-wrap">
                        <form id="mp-coupon-form" onsubmit="return false;">
                            <div class="input-group">
                                <input type="text" id="mp-coupon-code" class="form-control coupon-input rounded-0"
                                    placeholder="Have coupon code? Apply here"
                                    onkeydown="return event.key !== 'Enter';">
                                <div class="input-group-append">
                                    <button type="button" class="btn coupon-btn rounded-0" onclick="mpApplyCoupon()">Apply</button>
                                </div>
                            </div>
                            @guest
                            <small class="text-muted d-block mt-1">You must <a href="{{ route('login') }}">Login</a> as customer to apply coupon</small>
                            @endguest
                        </form>
                    </div>
                    {{-- applied coupon --}}
                    <div id="mp-coupon-applied-wrap" style="display:none;" class="mt-3">
                        <div class="input-group">
                            <div class="form-control rounded-0 fs-14 text-dark" id="mp-coupon-applied-code"></div>
                            <div class="input-group-append">
                                <button type="button" class="btn coupon-btn rounded-0" onclick="mpRemoveCoupon()">Change Coupon</button>
                            </div>
                        </div>
                    </div>

                    {{-- Proceed to Checkout --}}
                    <div class="mt-4">
                        <a href="{{ route('marketplace.checkout') }}" id="mp-checkout-btn"
                            class="btn btn-block fs-14 fw-700 rounded-0 px-4 text-white"
                            style="background:var(--primary,#d43533); padding:14px;">
                            Proceed to Checkout (<span id="mp-checkout-count">00</span>)
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
</div>

{{-- Processing modal --}}
<div id="mp-proc-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:12px;padding:40px;text-align:center;min-width:280px;">
        <h5>Processing ...</h5>
        <div class="loading-bar" style="width:220px;"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('nexa-assets/js/vendors.js') }}"></script>
<script>
var MP_CART_KEY   = 'mp_cart';
var MP_COUPON_KEY = 'mp_coupon';
var TAX_RATE      = 0.00;
// 1 point per $1 spent (matches Themacphinas earn_point logic)
var POINTS_PER_DOLLAR = 1;

function getCart()   { try{ return JSON.parse(localStorage.getItem(MP_CART_KEY)||'[]'); }catch(e){ return []; } }
function saveCart(c) { localStorage.setItem(MP_CART_KEY, JSON.stringify(c)); renderCart(); }
function getCoupon() { try{ return JSON.parse(localStorage.getItem(MP_COUPON_KEY)||'null'); }catch(e){ return null; } }
function saveCoupon(c){ localStorage.setItem(MP_COUPON_KEY, JSON.stringify(c)); renderSummary(getCart()); }

// ── HTML escape ──
function esc(s){ return String(s).replace(/[&<>"']/g,function(c){return({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]);}); }
function setText(id,v){ var e=document.getElementById(id); if(e) e.textContent=v; }

// ── Render cart items ──
function renderCart(){
    var cart  = getCart();
    var list  = document.getElementById('mp-cart-list');
    var empty = document.getElementById('mp-cart-empty');
    if (!list) return;

    if (cart.length === 0){
        list.innerHTML = '';
        empty.style.display = '';
        renderSummary([]);
        setText('mp-total-count', 0);
        return;
    }
    empty.style.display = 'none';
    setText('mp-total-count', cart.length);

    // seller header
    list.innerHTML = '<div class="pt-3 px-0">' +
        '<label class="aiz-checkbox d-block">' +
            '<input type="checkbox" class="check-seller" id="check-seller-0" checked>' +
            '<span class="fs-16 fw-700 text-dark ml-2 pb-3 d-block" style="border-bottom:1px dashed #e8e8e8;">' +
                'Milestour Shop (' + cart.length + ')' +
            '</span>' +
            '<span class="aiz-square-check"></span>' +
        '</label>' +
    '</div>';

    cart.forEach(function(item, idx){
        var li = document.createElement('li');
        li.className = 'list-group-item px-0 border-md-0';
        li.innerHTML =
            '<div class="row gutters-5 align-items-center">' +
                // checkbox
                '<div class="col-auto">' +
                    '<label class="aiz-checkbox"><input type="checkbox" class="check-one" data-idx="'+idx+'" checked><span class="aiz-square-check"></span></label>' +
                '</div>' +
                // img + name
                '<div class="col-md-5 col-10 d-flex align-items-center mb-2 mb-md-0" style="gap:10px;">' +
                    '<img src="'+esc(item.img||'')+'" class="img-fit" style="width:64px;height:64px;object-fit:cover;border-radius:4px;flex-shrink:0;" alt="'+esc(item.name)+'">' +
                    '<span>' +
                        '<span class="fs-14 fw-400 text-dark" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">'+esc(item.name)+'</span>' +
                        (item.variant ? '<span class="fs-12 text-secondary d-block mt-1">Variation: '+esc(item.variant)+'</span>' : '') +
                    '</span>' +
                '</div>' +
                // price
                '<div class="col-md col-4 ml-4 ml-sm-0 my-3 my-md-0 d-flex flex-column">' +
                    '<span class="fs-12 text-secondary">Price</span>' +
                    '<span class="fw-700 fs-14">$'+item.price.toFixed(2)+'</span>' +
                    '<span class="fs-12 text-secondary">Tax: $0.00</span>' +
                '</div>' +
                // qty + total
                '<div class="col-xl-4 col-md-3 col d-flex flex-column flex-xl-row justify-content-xl-between align-items-xl-center">' +
                    '<div class="mp-qty-ctrl">' +
                        '<button type="button" onclick="mpQty('+idx+',-1)">−</button>' +
                        '<input type="number" value="'+item.qty+'" min="1" max="99" onchange="mpSetQty('+idx+',this.value)">' +
                        '<button type="button" onclick="mpQty('+idx+',1)">+</button>' +
                    '</div>' +
                    '<div class="mr-2 mt-2 mt-xl-0">' +
                        '<span class="fw-700 fs-14" style="color:var(--primary,#d43533);">$'+(item.price*item.qty).toFixed(2)+'</span>' +
                    '</div>' +
                '</div>' +
                // remove
                '<div class="col-auto text-right">' +
                    '<button onclick="mpRemove('+idx+')" class="btn btn-sm bg-white border-0 p-1" title="Remove">' +
                        '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="16" viewBox="0 0 12.27 16">'+
                            '<path d="M17.9,9.037l-.258,7.8a2.569,2.569,0,0,1-2.577,2.485h-4.9A2.569,2.569,0,0,1,7.587,16.84l-.258-7.8a.645.645,0,0,1,1.289-.043l.258,7.8a1.289,1.289,0,0,0,1.289,1.239h4.9a1.289,1.289,0,0,0,1.289-1.241l.258-7.8a.645.645,0,0,1,1.289.043Zm.852-2.6a.644.644,0,0,1-.644.644H7.122a.644.644,0,1,1,0-1.289h2a.822.822,0,0,0,.82-.74,1.927,1.927,0,0,1,1.922-1.736h1.5a1.927,1.927,0,0,1,1.922,1.736.822.822,0,0,0,.82.74h2a.644.644,0,0,1,.644.644ZM11.058,5.8h3.11a2.126,2.126,0,0,1-.165.608.644.644,0,0,0-.64-.58h-1.5a.644.644,0,0,0-.64.58A2.126,2.126,0,0,1,11.058,5.8Zm.649,9.761V10.072a.644.644,0,0,0-1.289,0v5.488a.644.644,0,0,0,1.289,0Zm3.1,0V10.072a.644.644,0,1,0-1.289,0v5.488a.644.644,0,1,0,1.289,0Z" transform="translate(-6.478 -3.322)" fill="#9d9da6"/>'+
                        '</svg>' +
                    '</button>' +
                '</div>' +
            '</div>';
        list.appendChild(li);
    });

    renderSummary(cart);
    bindChecks();
    syncCheckAll();
}

// ── Summary (exact Themacphinas cart_summary calculation) ──
function renderSummary(cart){
    // only checked items
    var active = cart.filter(function(_,i){
        var cb = document.querySelector('.check-one[data-idx="'+i+'"]');
        return !cb || cb.checked;
    });
    if (!active.length && cart.length) active = cart;

    var sub    = active.reduce(function(s,i){ return s + i.price * i.qty; }, 0);
    var tax    = sub * TAX_RATE;
    // clubpoints: 1 pt per $1 (matches Themacphinas earn_point pattern)
    var points = Math.floor(sub * POINTS_PER_DOLLAR);
    var count  = active.reduce(function(s,i){ return s + i.qty; }, 0);
    var coupon = getCoupon();
    var disc   = coupon ? Math.min(coupon.discount, sub) : 0;
    var total  = Math.max(0, sub + tax - disc);

    setText('mp-stat-products', String(count).padStart(2,'0'));
    setText('mp-stat-points',   String(points).padStart(2,'0'));
    setText('mp-sub-count',     String(active.length).padStart(2,'0'));
    setText('mp-subtotal',      '$'+sub.toFixed(2));
    setText('mp-tax',           '$'+tax.toFixed(2));
    setText('mp-total',         '$'+total.toFixed(2));
    setText('mp-checkout-count',String(active.length).padStart(2,'0'));

    // coupon row
    var cRow = document.getElementById('mp-coupon-row');
    if (cRow) cRow.style.display = disc > 0 ? '' : 'none';
    setText('mp-coupon-discount', '-$'+disc.toFixed(2));

    // coupon UI
    var applyWrap   = document.getElementById('mp-coupon-apply-wrap');
    var appliedWrap = document.getElementById('mp-coupon-applied-wrap');
    if (coupon && coupon.code) {
        if (applyWrap)   applyWrap.style.display   = 'none';
        if (appliedWrap) appliedWrap.style.display  = '';
        setText('mp-coupon-applied-code', coupon.code);
    } else {
        if (applyWrap)   applyWrap.style.display   = '';
        if (appliedWrap) appliedWrap.style.display  = 'none';
    }
}

// ── Coupon apply / remove ──
function mpApplyCoupon(){
    var code = (document.getElementById('mp-coupon-code').value || '').trim().toUpperCase();
    if (!code) return;
    @auth
    // Demo: any code gives 10% off (replace with real AJAX when needed)
    var cart   = getCart();
    var sub    = cart.reduce(function(s,i){ return s + i.price * i.qty; }, 0);
    var disc   = parseFloat((sub * 0.10).toFixed(2));
    saveCoupon({ code: code, discount: disc });
    @else
    alert('You must login as a customer to apply coupon.');
    @endauth
}
function mpRemoveCoupon(){
    localStorage.removeItem(MP_COUPON_KEY);
    var inp = document.getElementById('mp-coupon-code');
    if (inp) inp.value = '';
    renderSummary(getCart());
}

// ── Qty controls ──
function mpQty(idx, delta){
    var cart = getCart();
    if (!cart[idx]) return;
    cart[idx].qty = Math.max(1, Math.min(99, cart[idx].qty + delta));
    saveCart(cart);
}
function mpSetQty(idx, val){
    var cart = getCart();
    if (!cart[idx]) return;
    cart[idx].qty = Math.max(1, Math.min(99, parseInt(val)||1));
    saveCart(cart);
}
function mpRemove(idx){
    var cart = getCart();
    cart.splice(idx, 1);
    saveCart(cart);
}

// ── Checkboxes ──
function bindChecks(){
    document.querySelectorAll('.check-one').forEach(function(cb){
        cb.addEventListener('change', function(){ renderSummary(getCart()); syncCheckAll(); });
    });
    var sc = document.getElementById('check-seller-0');
    if (sc) sc.addEventListener('change', function(){
        document.querySelectorAll('.check-one').forEach(function(c){ c.checked = sc.checked; });
        renderSummary(getCart()); syncCheckAll();
    });
    var ca = document.getElementById('mp-check-all');
    if (ca) ca.addEventListener('change', function(){
        document.querySelectorAll('.check-one, .check-seller').forEach(function(c){ c.checked = ca.checked; });
        renderSummary(getCart());
    });
}
function syncCheckAll(){
    var all = document.querySelectorAll('.check-one');
    var ca  = document.getElementById('mp-check-all');
    if (ca && all.length) ca.checked = Array.from(all).every(function(c){ return c.checked; });
}

document.addEventListener('DOMContentLoaded', renderCart);
</script>
@endpush
