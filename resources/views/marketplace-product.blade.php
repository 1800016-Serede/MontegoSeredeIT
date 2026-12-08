@extends('layout.mainlayout')

@push('styles')
<link rel="stylesheet" href="{{ asset('nexa-assets/css/vendors.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/aiz-core.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/custom-style.css') }}">
<style>
/* ── Spacing fix: push content below fixed header ── */
.product-details { background:#fff; padding-top:80px; }

/* ── Gallery ── */
.thumb-container { height:420px; }
@media(max-width:767px){ .thumb-container{ height:auto; } }
.thumb-slider .swiper-slide {
    height:80px !important; border-radius:8px; overflow:hidden;
    border:1px solid #e8e8e8; background:#f5f5f5; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
}
.thumb-slider .swiper-slide.swiper-slide-thumb-active{ border-color:var(--primary,#d43533); }
.thumb-slider .swiper-slide img{ width:100%; height:100%; object-fit:cover; }
.main-slider .swiper-slide {
    border-radius:8px; border:1px solid #e8e8e8; background:#f5f5f5;
    overflow:hidden; aspect-ratio:1/1;
    display:flex; align-items:center; justify-content:center;
}
.main-slider .swiper-slide img{ width:100%; height:100%; object-fit:cover; }
.swiper-button-prev,.swiper-button-next{ color:#292933; }
.img-preview-btn{
    position:absolute; bottom:12px; left:50%; transform:translateX(-50%);
    background:rgba(255,255,255,.9); opacity:0; transition:opacity .3s; white-space:nowrap;
}
.main-slider .swiper-slide:hover .img-preview-btn{ opacity:1; }

/* ── Flash Sale banner (matches Themacphinas) ── */
.flash-sale{
    background: linear-gradient(90deg,#d43533 0%,#e84040 100%);
    border-radius:8px;
}
.flash-sale .flashSaleCountdown{ letter-spacing:.5px; }

/* ── Pricing box ── */
.pricing-box{ background:#f5f5f5; border-radius:8px; padding:20px; }
.discount-badge{ background:var(--primary,#d43533); border-radius:4px; }

/* ── Qty ── */
.qty-box{ border:1px solid #dfdfe6; border-radius:4px; display:inline-flex; align-items:center; }
.qty-box button{ background:transparent; border:0; padding:6px 14px; font-size:20px; line-height:1; cursor:pointer; }
.qty-box input{ width:44px; text-align:center; border:0; font-size:16px; font-weight:600; outline:none; }

/* ── Buttons ── */
.btn-buy-now{ background:#111; color:#fff; border:0; border-radius:4px; padding:18px 20px; font-size:14px; font-weight:700; transition:.2s; cursor:pointer; }
.btn-buy-now:hover{ opacity:.8; }
.btn-add-cart{ background:rgba(0,128,254,.12); color:#0080fe; border:0; border-radius:4px; padding:18px 20px; font-size:14px; font-weight:700; transition:.2s; cursor:pointer; }
.btn-add-cart:hover{ background:#0080fe; color:#fff; }

/* ── Seller/Brand info box ── */
.store-logo-container{ flex-shrink:0; }

/* ── Nav tabs ── */
.product-details-nav-tab .nav-tab-header{ background:#fff; border-bottom:1px solid #e8e8e8; position:sticky; top:0; z-index:100; }
.tab-scroll-wrapper{ overflow-x:auto; white-space:nowrap; }
.tab-scroll-wrapper::-webkit-scrollbar{ display:none; }
#tabLinks{ list-style:none; position:relative; }
#tabLinks li{ display:inline-block; }
#tabLinks .nav-link{ display:inline-block; padding:16px 0; margin-right:32px; font-size:16px; font-weight:700; color:#9d9da6; text-decoration:none; transition:.2s; }
#tabLinks .nav-link:hover{ color:#292933; }
.tab-underline{ position:absolute; bottom:0; height:2px; background:var(--primary,#d43533); transition:left .3s,width .3s; }

/* ── Related products ── */
.rp-card{ border:1px solid #e8e8e8; border-radius:8px; overflow:hidden; background:#fff; transition:box-shadow .2s,transform .2s; }
.rp-card:hover{ box-shadow:0 8px 24px rgba(0,0,0,.1); transform:translateY(-3px); }
.rp-card .rp-img{ overflow:hidden; }
.rp-card img{ width:100%; aspect-ratio:1/1; object-fit:cover; transition:transform .4s; }
.rp-card:hover img{ transform:scale(1.05); }

/* ── Warranty items ── */
.warranty-section ul li{ margin-bottom:8px; }
.warranty-section ul li img{ width:20px; height:20px; flex-shrink:0; }

/* ── Reviews ── */
.reviews-ratings-container,.product-queries-container,.frequently-bought-container{ background:#fff; border:1px solid #e8e8e8; border-radius:8px; }
.filter-rating-wrapper{ gap:6px; }
.rating-point{ cursor:pointer; }
.rating-point input{ display:none; }
.rating-point.active{ border-color:#292933 !important; background:#292933 !important; }
.rating-point.active svg path{ fill:#fff; }
.single-review-item{ border-bottom:1px solid #f0f0f0; padding:16px 0; }
.single-review-item:last-child{ border-bottom:0; }
.review-star svg{ width:14px; height:14px; }

/* ── Product Queries ── */
.single-question{ gap:10px; margin-bottom:12px; }

/* ── Frequently bought / seller carousel ── */
.fb-card{ flex:0 0 140px; }
@media(max-width:575px){ .fb-card{ flex:0 0 100px; } }
.fb-card img{ width:100%; aspect-ratio:1/1; object-fit:cover; border-radius:6px; }

/* ── Variation picker ── */
.mp-variant-box{ display:none; }
.mp-variant-box.show{ display:block; }
.aiz-megabox{ display:inline-block; cursor:pointer; }
.aiz-megabox input[type=radio]{ display:none; }
.aiz-megabox-elem{ padding:6px 14px; border:1px solid #dfdfe6; border-radius:4px; font-size:14px; transition:.2s; background:#fff; }
.aiz-megabox input[type=radio]:checked + .aiz-megabox-elem{ border-color:#292933; background:#292933; color:#fff; }
.color-swatch{ width:28px; height:28px; border-radius:50%; border:2px solid #dfdfe6; cursor:pointer; display:inline-block; transition:.2s; }
.aiz-megabox input[type=radio]:checked + .aiz-megabox-elem .color-swatch{ border-color:#292933; box-shadow:0 0 0 2px #fff, 0 0 0 4px #292933; }
/* selected summary */
.selected-variations .badge-variant{ background:#f5f5f5; color:#292933; border-radius:4px; padding:2px 8px; font-size:12px; }

/* ── Added-to-cart modal ── */
#mp-added-modal .modal-content{ border-radius:12px; }
#mp-added-modal .success-bar{ background:#e8fff3; border-radius:8px; }

/* ── Loading modal ── */
#mp-loading-modal .modal-content{ border-radius:12px; }
.loading-bar{ height:4px; background:#e8e8e8; border-radius:4px; overflow:hidden; position:relative; margin:12px auto 0; }
.loading-bar::after{ content:''; position:absolute; left:-40%; width:40%; height:100%; background:var(--primary,#d43533); border-radius:4px; animation:loadbar 1.4s ease-in-out infinite; }
@keyframes loadbar{ 0%{left:-40%}100%{left:100%} }
@keyframes mp-spin{ to{transform:rotate(360deg)} }
</style>
@endpush

@section('content')
@php
$pName    = is_object($product) ? $product->name  : $product['name'];
$pPrice   = is_object($product) ? $product->price  : $product['price'];
$pOld     = is_object($product) ? $product->original_price : ($product['original_price'] ?? null);
$pDisc    = ($pOld && $pOld > $pPrice) ? round((1 - $pPrice / $pOld) * 100) : null;
$pImg     = is_object($product) ? $product->image  : ($product['image_url'] ?? '');
$pDesc    = is_object($product) ? ($product->description ?? '') : ($product['description'] ?? '');
$pCat     = is_object($product) ? $product->category : $product['category'];
$pBadge   = is_object($product) ? ($product->badge ?? null) : ($product['badge'] ?? null);
$pRating  = is_object($product) ? ($product->rating ?? 4.5) : ($product['rating'] ?? 4.5);
$pReviews = is_object($product) ? ($product->review_count ?? 0) : ($product['review_count'] ?? 0);
$pStock   = is_object($product) ? ($product->stock ?? 100) : ($product['stock'] ?? 100);
$pSlug    = is_object($product) ? $product->slug : \Illuminate\Support\Str::slug($pName);
$isFlash  = is_object($product) ? ($product->is_flash_deal ?? false) : ($product['is_flash_deal'] ?? false);
$isBest   = is_object($product) ? ($product->is_best_seller ?? false) : ($product['is_best_seller'] ?? false);
$flashEnd = date('Y/m/d H:i:s', strtotime('+6 hours')); // fallback end time

// Build gallery
$pImages  = is_object($product) ? ($product->images ?? [$pImg]) : [$pImg];
$allImages = (is_array($pImages) && count($pImages)) ? $pImages : [$pImg];
$extras = [
    'https://images.unsplash.com/photo-1578574577315-3fbeb0cecdc2?w=600&q=70',
    'https://images.unsplash.com/photo-1606924842584-a5f32c74d76a?w=600&q=70',
    'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=600&q=70',
    'https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=600&q=70',
];
$ei = 0;
while (count($allImages) < 4 && isset($extras[$ei])) {
    if (!in_array($extras[$ei], $allImages)) $allImages[] = $extras[$ei];
    $ei++;
}
@endphp

<div class="product-details">
<div class="container">
    <div class="pt-4 pb-5">
        <div class="row">

            {{-- ============ LEFT: Gallery ============ --}}
            <div class="col-sm-12 col-lg-6 mb-4 mb-lg-0">
                {{-- Breadcrumb --}}
                <ul class="breadcrumb bg-transparent pt-0 px-0 pb-10px d-flex align-items-center flex-wrap" style="gap:0 4px;list-style:none;">
                    <li class="fs-12 fw-400 opacity-50"><a class="text-reset" href="{{ route('marketplace') }}">Marketplace</a></li>
                    <i class="las la-angle-right fs-11 text-secondary mx-1"></i>
                    <li class="fs-12 fw-400 opacity-50 text-capitalize">{{ $pCat }}</li>
                    <i class="las la-angle-right fs-11 text-secondary mx-1"></i>
                    <li class="fs-12 fw-400 text-truncate" style="max-width:220px;">{{ $pName }}</li>
                </ul>

                <div class="row">
                    {{-- Thumbnails --}}
                    <div class="col-md-2 col-lg-3 col-xl-2 order-2 order-md-1">
                        <div class="thumb-container position-relative overflow-hidden" style="border-radius:8px;">
                            <div class="swiper thumb-slider w-100 h-100">
                                <div class="swiper-wrapper">
                                    @foreach($allImages as $img)
                                    <div class="swiper-slide"><img src="{{ $img }}" alt="{{ $pName }}"></div>
                                    @endforeach
                                </div>
                            </div>
                            @if(count($allImages) > 4)
                            <div class="position-absolute bottom-0 start-0 w-100 d-flex" style="z-index:10;">
                                <button type="button" class="thumb-btn-up border-0 flex-fill d-flex align-items-center justify-content-center py-1" style="background:rgba(255,255,255,.9);">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="22" viewBox="0 -960 960 960" width="22" fill="#111"><path d="m480-555.69-184 184L267.69-400 480-612.31 692.31-400 664-371.69l-184-184Z"/></svg>
                                </button>
                                <button type="button" class="thumb-btn-down border-0 flex-fill d-flex align-items-center justify-content-center py-1" style="background:rgba(255,255,255,.9);">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="22" viewBox="0 -960 960 960" width="22" fill="#111"><path d="M480-371.69 267.69-584 296-612.31l184 184 184-184L692.31-584 480-371.69Z"/></svg>
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                    {{-- Main Slider --}}
                    <div class="col-md-10 col-lg-9 col-xl-10 pl-lg-0 order-1 order-md-2">
                        <div class="swiper main-slider position-relative">
                            <div class="swiper-wrapper">
                                @foreach($allImages as $img)
                                <div class="swiper-slide lightbox-item">
                                    <img src="{{ $img }}" class="lightbox-source" alt="{{ $pName }}">
                                    <div class="img-preview-btn rounded-pill overflow-hidden">
                                        <a href="#" class="woodmart-show-product-gallery border-0 bg-transparent d-inline-flex align-items-center px-3 py-2">
                                            <span class="d-inline-flex align-items-center justify-content-center w-40px h-40px rounded-circle bg-white me-2 flex-shrink-0">
                                                <i class="las la-expand-arrows-alt fs-16 text-dark"></i>
                                            </span>
                                            <span class="fs-14 fw-400 text-dark">Click to Enlarge</span>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ RIGHT: Product Info (matches Themacphinas details.blade.php) ============ --}}
            <div class="col-sm-12 col-lg-6">

                {{-- Actions: Compare + Wishlist + Share (exact Themacphinas top-right) --}}
                <div class="d-flex align-items-center justify-content-end pb-20px right-side-cws">
                    <div class="mx-3">
                        <button type="button" class="p-0 d-flex align-items-center bg-transparent fs-12 fw-400 text-secondary border-0 hov-text-dark has-transition" style="gap:6px;" onclick="mpAddToCompare()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16">
                                <g transform="translate(0.7)"><g transform="translate(0.158)"><path d="M304.755,426.408v-2.032a.5.5,0,1,1,.993,0v3.239a.5.5,0,0,1-.5.5h-3.216a.5.5,0,0,1,0-1h2.006a6.924,6.924,0,0,0-11.8,1,.5.5,0,0,1-.666.221.5.5,0,0,1-.219-.672,7.913,7.913,0,0,1,13.4-1.256Z" transform="translate(-291.306 -423.269)" fill="#9d9da6"/></g><g transform="translate(0 10.879)"><path d="M292.141,414.371V416.4a.5.5,0,1,1-.993,0v-3.238a.5.5,0,0,1,.5-.5h3.216a.5.5,0,0,1,0,1h-2.006a6.924,6.924,0,0,0,11.8-1,.493.493,0,0,1,.666-.221.5.5,0,0,1,.219.671,7.913,7.913,0,0,1-13.4,1.256Z" transform="translate(-291.148 -412.39)" fill="#9d9da6"/></g></g>
                                <rect width="16" height="16" fill="none"/>
                            </svg>
                            <span class="ml-2 d-block compare">Compare</span>
                        </button>
                    </div>
                    <div class="mx-3">
                        <button type="button" class="mp-wishlist-toggle p-0 d-flex align-items-center bg-transparent fs-12 fw-400 text-secondary border-0 hov-text-dark has-transition" style="gap:6px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                <g transform="translate(-517 -979)"><g transform="translate(517 980)"><path d="M290.82,413.6a4.5,4.5,0,0,0-6.364,0l-.318.318-.318-.318a4.5,4.5,0,0,0-6.364,6.364l6.046,6.054a.9.9,0,0,0,1.272,0l6.046-6.054A4.5,4.5,0,0,0,290.82,413.6Zm-.707,5.657-5.975,5.984-5.975-5.984a3.5,3.5,0,1,1,4.95-4.95l.389.389a.9.9,0,0,0,1.272,0l.389-.389a3.5,3.5,0,0,1,4.95,4.95Z" transform="translate(-276.138 -412.286)" fill="#9d9da6"/></g>
                                <rect width="16" height="16" transform="translate(517 979)" fill="none"/></g>
                            </svg>
                            <span class="ml-2 d-block wishlist">Wishlist</span>
                        </button>
                    </div>
                    <div>
                        <button type="button" class="p-0 d-flex align-items-center bg-transparent fs-12 fw-400 text-secondary border-0 hov-text-dark has-transition" style="gap:6px;"
                            onclick="if(navigator.share){navigator.share({title:'{{ addslashes($pName) }}',url:window.location.href})}else{navigator.clipboard.writeText(window.location.href).then(function(){alert('Link copied!');})}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                <g transform="translate(-1577 -240)">
                                <path d="M5.121,22.366a.556.556,0,0,1-.181-.029.583.583,0,0,1-.4-.583c0-.087.6-8.547,9.083-9.211V9.5a.583.583,0,0,1,1-.408l5.75,5.873a.583.583,0,0,1,0,.816l-5.75,5.873a.583.583,0,0,1-1-.408V18.264c-5.663.216-7.985,3.787-8.008,3.831a.583.583,0,0,1-.492.271Zm9.666-11.437v2.159a.583.583,0,0,1-.562.583,8.263,8.263,0,0,0-8.157,6.208,12.051,12.051,0,0,1,8.1-2.8H14.2a.583.583,0,0,1,.583.583v2.159l4.37-4.445Z" transform="translate(1572.462 232.082)" fill="#9d9da6"/>
                                <rect width="16" height="16" transform="translate(1577 240)" fill="none"/></g>
                            </svg>
                            <span class="ml-2 d-block share">Share</span>
                        </button>
                    </div>
                </div>

                {{-- Product Name --}}
                <h1 class="fs-20 fw-600 text-dark mb-3">{{ $pName }}</h1>

                {{-- Brand + Ask about this product --}}
                <div class="d-flex flex-wrap flex-column flex-sm-row align-items-sm-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="fs-14 fw-400 text-dark pr-2">Category:</span>
                        <span class="fs-14 fw-400 text-capitalize" style="color:#0080fe;">{{ $pCat }}</span>
                    </div>
                    <div>
                        <a href="#description" class="d-inline-flex align-items-center my-1 my-sm-0 fs-14 fw-400 border-0 bg-transparent" style="color:#0080fe; gap:6px; text-decoration:none;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13.6" height="16" viewBox="0 0 13.6 16"><path d="M127.2-864l-.2-2.4h-.2a6.56,6.56,0,0,1-4.82-1.98A6.56,6.56,0,0,1,120-873.2a6.56,6.56,0,0,1,1.98-4.82A6.56,6.56,0,0,1,126.8-880a6.624,6.624,0,0,1,2.65.53,6.868,6.868,0,0,1,2.16,1.46,6.867,6.867,0,0,1,1.46,2.16,6.624,6.624,0,0,1,.53,2.65,8.543,8.543,0,0,1-.49,2.88,10.192,10.192,0,0,1-1.34,2.56,11.331,11.331,0,0,1-2.02,2.14A12.522,12.522,0,0,1,127.2-864Zm-.42-4.82a.79.79,0,0,0,.58-.24.79.79,0,0,0,.24-.58.79.79,0,0,0-.24-.58.79.79,0,0,0-.58-.24.79.79,0,0,0-.58.24.79.79,0,0,0-.24.58.79.79,0,0,0,.24.58A.79.79,0,0,0,126.78-868.82Zm-.58-2.54h1.2a2.059,2.059,0,0,1,.12-.84,4.744,4.744,0,0,1,.76-.88,3.692,3.692,0,0,0,.6-.78,1.785,1.785,0,0,0,.24-.9,1.78,1.78,0,0,0-.69-1.53,2.667,2.667,0,0,0-1.63-.51,2.263,2.263,0,0,0-1.48.49,2.606,2.606,0,0,0-.84,1.19l1.12.44a1.853,1.853,0,0,1,.38-.67,1.015,1.015,0,0,1,.82-.33,1.035,1.035,0,0,1,.81.3.966.966,0,0,1,.27.66,1,1,0,0,1-.2.61,4.965,4.965,0,0,1-.48.55,3.217,3.217,0,0,0-.85.95A3.562,3.562,0,0,0,126.2-871.36Z" transform="translate(-120 880)" fill="#0080fe"/></svg>
                            <span>Ask about this product</span>
                        </a>
                    </div>
                </div>

                {{-- Rating + Reviews --}}
                <div class="d-flex flex-wrap flex-column flex-sm-row align-items-sm-center justify-content-between mt-2">
                    <div class="d-flex align-items-center mb-2 mb-md-0" style="gap:6px;">
                        <div class="d-flex align-items-center pr-10px" style="gap:2px;">
                            @for($s=1;$s<=5;$s++)
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $s <= round($pRating) ? '#f3af3d' : '#dfdfe6' }}"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            @endfor
                        </div>
                        <span class="fs-14 text-dark fw-700">{{ $pRating }}</span>
                        <span class="fs-14 text-secondary fw-400">/5.0</span>
                        <span class="fs-14 text-secondary fw-400">({{ number_format($pReviews) }} reviews)</span>
                    </div>
                </div>

                {{-- Viewing count (live feel) --}}
                <div class="d-flex align-items-center mt-3" style="gap:6px;" id="live-product-viewing-visitors">
                    <span class="pulse position-relative d-inline-flex align-items-center justify-content-center" style="width:15px;height:15px;">
                        <span style="display:block;width:8px;height:8px;background:#28a745;border-radius:50%;animation:pulse-ring 1.5s infinite;"></span>
                    </span>
                    <span class="fs-14 fw-700 text-dark" id="mp-viewer-count">12</span>
                    <span class="fs-14 fw-400 text-dark">People are viewing right now</span>
                </div>

                {{-- Today's Deal badge --}}
                @if($isBest)
                <div class="mt-4">
                    <div class="py-10px px-20px rounded" style="background:#111; display:flex; justify-content:space-between; align-items:center; border-radius:8px;">
                        <span class="fs-14 fw-700" style="color:#f3af3d;">Best Seller</span>
                        <span class="fs-14 fw-600" style="color:#f3af3d;">Top-rated by travellers</span>
                    </div>
                </div>
                @endif

                {{-- Flash Sale banner (exact Themacphinas structure) --}}
                @if($isFlash)
                <div id="flashSaleBox" class="flash-sale py-10px px-20px d-flex flex-wrap align-items-center justify-content-between mt-3" style="border-radius:8px;">
                    <div class="d-flex align-items-center" style="gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12.8" height="16" viewBox="0 0 12.8 16"><path d="M163.2-864l.8-5.6h-4l7.2-10.4h1.6l-.8,6.4h4.8l-8,9.6Z" transform="translate(-160 880)" fill="#fff"/></svg>
                        <span class="fs-14 fw-700 text-white text-uppercase">Flash Sale</span>
                    </div>
                    <span class="fs-14 fw-400 text-white flashSaleCountdown" data-end-date="{{ $flashEnd }}">Loading...</span>
                </div>
                @endif

                {{-- ── VARIATION SECTION (exact Themacphinas selectVariantCanvas pattern) ── --}}
                @php
                    $pVariations = is_object($product) ? ($product->variations ?? []) : ($product['variations'] ?? []);
                    $pColors     = is_object($product) ? ($product->colors ?? []) : ($product['colors'] ?? []);
                    $hasVariants = !empty($pVariations) || !empty($pColors);
                    // Demo variants for products whose name implies them
                    $demoVariants = [];
                    $nameLower = strtolower($pName);
                    if (str_contains($nameLower,'hoodie') || str_contains($nameLower,'cap') || str_contains($nameLower,'jacket') || str_contains($nameLower,'shirt') || str_contains($nameLower,'tote')) {
                        $demoVariants['Size']  = ['XS','S','M','L','XL','XXL'];
                        $demoVariants['Color'] = ['#111111:#222','#d43533:Red','#0080fe:Blue','#28a745:Green'];
                        $hasVariants = true;
                    } elseif (str_contains($nameLower,'backpack') || str_contains($nameLower,'bag')) {
                        $demoVariants['Color'] = ['#111111:#222','#d43533:Red','#0080fe:Blue'];
                        $hasVariants = true;
                    }
                @endphp
                @if($hasVariants)
                <div class="mt-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-inline-flex align-items-center">
                            <h5 class="fs-16 fw-600 text-secondary mr-2 mb-0">Variation</h5>
                            <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#9d9da6"><path d="M454-298h52v-230h-52v230Zm25.79-290.46q11.94 0 20.23-8.08 8.29-8.08 8.29-20.02t-8.08-20.23q-8.08-8.28-20.02-8.28T459.98-637q-8.29 8.08-8.29 20.02t8.08 20.23q8.08 8.29 20.02 8.29Zm.55 472.46q-75.11 0-141.48-28.42-66.37-28.42-116.18-78.21-49.81-49.79-78.25-116.09Q116-405.01 116-480.39q0-75.38 28.42-141.25t78.21-115.68q49.79-49.81 116.09-78.25Q405.01-844 480.39-844q75.38 0 141.25 28.42t115.68 78.21q49.81 49.79 78.25 115.85Q844-555.45 844-480.34q0 75.11-28.42 141.48-28.42 66.37-78.21 116.18-49.79 49.81-115.85 78.25Q555.45-116 480.34-116Zm-.34-52q130 0 221-91t91-221q0-130-91-221t-221-91q-130 0-221 91t-91 221q0 130 91 221t221 91Zm0-312Z"/></svg>
                        </div>
                    </div>
                    <div class="border rounded-2 px-20px py-10px" style="border-color:#dfdfe6;">
                        @if(!empty($demoVariants))
                            @foreach($demoVariants as $attrName => $attrVals)
                            <div class="py-10px {{ !$loop->first ? 'border-top' : '' }}" style="border-color:#f0f0f0;">
                                <p class="mb-2 fs-14 fw-700 text-dark">{{ $attrName }}</p>
                                <div class="d-flex flex-wrap" style="gap:6px;">
                                    @if(str_starts_with($attrVals[0], '#'))
                                        @foreach($attrVals as $cv)
                                            @php [$hex,$cname] = explode(':', $cv, 2); @endphp
                                            <label class="aiz-megabox" data-title="{{ $cname }}">
                                                <input type="radio" name="variant_{{ $attrName }}" value="{{ $cname }}" {{ $loop->first ? 'checked' : '' }} onchange="mpVariantChange()">
                                                <span class="aiz-megabox-elem p-1">
                                                    <span class="color-swatch" style="background:{{ $hex }};"></span>
                                                </span>
                                            </label>
                                        @endforeach
                                    @else
                                        @foreach($attrVals as $vi => $val)
                                            <label class="aiz-megabox">
                                                <input type="radio" name="variant_{{ $attrName }}" value="{{ $val }}" {{ $vi===0 ? 'checked' : '' }} onchange="mpVariantChange()">
                                                <span class="aiz-megabox-elem">{{ $val }}</span>
                                            </label>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        @elseif(!empty($pVariations))
                            @foreach($pVariations as $attrName => $attrVals)
                            <div class="py-10px {{ !$loop->first ? 'border-top' : '' }}" style="border-color:#f0f0f0;">
                                <p class="mb-2 fs-14 fw-700 text-dark">{{ $attrName }}</p>
                                <div class="d-flex flex-wrap" style="gap:6px;">
                                    @foreach((array)$attrVals as $vi => $val)
                                    <label class="aiz-megabox">
                                        <input type="radio" name="variant_{{ $attrName }}" value="{{ $val }}" {{ $vi===0 ? 'checked' : '' }} onchange="mpVariantChange()">
                                        <span class="aiz-megabox-elem">{{ $val }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                @endif

                {{-- ── PRICING SECTION (matches Themacphinas) ── --}}
                <div class="mt-4">
                    <h5 class="fs-16 fw-600 text-secondary mb-2">Pricing</h5>
                    <div class="pricing-box">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="m-0 fs-20 fw-600 text-dark">
                                    ${{ number_format($pPrice, 2) }}
                                </h6>
                                @if($pOld && $pOld != $pPrice)
                                <del class="m-0 fs-14 fw-400 text-secondary px-0">${{ number_format($pOld, 2) }}</del>
                                @endif
                            </div>
                        </div>
                        @if($pDisc)
                        <div class="d-flex flex-wrap align-items-center py-5px mt-2" style="gap:8px;">
                            <span class="discount-badge fs-12 fw-700 text-white py-1 px-2">-{{ $pDisc }}%</span>
                            @if($isFlash)
                            <span class="fs-12 fw-700 text-white px-2 py-1 rounded" style="background:#d43533;">
                                ⚡ Flash Deal Price
                            </span>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                {{-- ── QTY + BUTTONS (matches Themacphinas) ── --}}
                <div class="border rounded p-3 mt-4" style="border-style:dashed !important; border-color:#dfdfe6 !important;">
                    <div class="d-flex pb-10px flex-wrap align-items-center justify-content-between">
                        <div>
                            {{-- Total price display (updates with qty, like Themacphinas chosen_price_div) --}}
                            <div class="mb-2">
                                <strong id="chosen_price" class="fs-24 fw-bold text-dark">${{ number_format($pPrice, 2) }}</strong>
                                @if($pOld && $pOld != $pPrice)
                                <del class="fs-14 text-secondary ms-2" id="chosen_old_price">${{ number_format($pOld, 2) }}</del>
                                @endif
                            </div>
                            @if($pStock > 0)
                            <p class="m-0 fs-14 fw-600" style="color:#0080fe;">
                                <span>{{ $pStock }} Available</span>
                            </p>
                            @else
                            <p class="m-0 fs-14 fw-600 text-danger">Out of Stock</p>
                            @endif
                            <p class="m-0 fs-14 fw-400 text-secondary">Minimum order qty <span class="text-dark fw-700">1</span></p>
                        </div>
                        <div class="d-flex align-items-center flex-wrap" style="gap:10px;">
                            <span class="fs-14 fw-400 text-secondary">QTY</span>
                            <div class="qty-box">
                                <button type="button" onclick="mpQty(-1)">−</button>
                                <input type="number" id="mp-qty" value="1" min="1" max="{{ $pStock }}">
                                <button type="button" onclick="mpQty(1)">+</button>
                            </div>
                        </div>
                    </div>
                    {{-- selected variant summary --}}
                    <div id="mp-variant-summary" class="selected-variations pt-10px mt-2" style="display:none;border-top:1px dashed #dfdfe6;">
                        <p class="mb-1 fs-14 fw-600 text-dark d-flex align-items-center" style="gap:6px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path d="M56,48a8,8,0,1,0,8,8A8,8,0,0,0,56,48ZM54.765,58.835a.53.53,0,0,1-.338.169.555.555,0,0,1-.342-.173l-2.154-2.154.685-.685,1.815,1.815,4.8-4.835.673.7Z" transform="translate(-48 -48)" fill="#007bff"/></svg>
                            Selected Product Summary
                        </p>
                        <span class="fs-14 fw-400 text-secondary">{{ strlen($pName)>80 ? substr($pName,0,80).'...' : $pName }} – <span id="selected_variant"></span></span>
                    </div>

                    <div class="d-flex flex-wrap flex-md-nowrap align-items-center mt-3" style="gap:10px;">
                        <button type="button" class="btn-buy-now flex-fill" onclick="mpBuyNow()">Buy Now</button>
                        <button type="button" class="btn-add-cart flex-fill" id="mp-add-cart-btn" onclick="mpAddToCart()">
                            Add to Cart <span id="mp-cart-count">(01)</span>
                        </button>
                    </div>

                    {{-- WhatsApp Order (exact Themacphinas whatsapp_order pattern) --}}
                    @php
                        $waNumber  = preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER', ''));
                        $waEnabled = !empty($waNumber) && env('WHATSAPP_ORDER', false);
                        if ($waEnabled) {
                            $waTemplate = env('WHATSAPP_ORDER_TEMPLATE', 'Hi, I want to order [[productTitle]] from [[storeName]]. Link: [[productUrl]]');
                            $waMsg = str_replace(
                                ['[[storeName]]','[[productTitle]]','[[productUrl]]'],
                                [config('app.name'), $pName, url()->current()],
                                $waTemplate
                            );
                            $waUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode($waMsg);
                        }
                    @endphp
                    @if($waEnabled)
                    <div class="order-via-whatsapp mt-2">
                        <a href="{{ $waUrl }}" target="_blank" class="d-inline-flex align-items-center" style="gap:4px;color:#25d366;text-decoration:none;">
                            <i class="lab la-whatsapp fs-20"></i>
                            <span class="fs-14 fw-400">Order Via WhatsApp</span>
                        </a>
                    </div>
                    @endif

                    <div>
                        <button type="button" class="out-of-stock fw-600 d-none text-white bg-secondary border-0 rounded-1 fs-14 fw-bold py-20px px-20px w-100 mt-2" disabled>
                            <i class="la la-cart-arrow-down"></i> Out of Stock
                        </button>
                    </div>
                </div>

                {{-- ── SOLD BY + BRAND (matches Themacphinas) ── --}}
                <div class="py-20px d-flex flex-wrap flex-xl-nowrap align-items-center mt-1" style="gap:8px;">
                    {{-- Sold by --}}
                    <div class="d-flex align-items-center bg-light p-20px rounded-2 w-100" style="gap:12px;">
                        <div class="store-logo-container w-48px h-48px bg-white border rounded d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0">
                            <i class="las la-store fs-24 text-secondary"></i>
                        </div>
                        <div>
                            <p class="m-0 fs-14">
                                <span class="fw-400 text-secondary">Sold by</span>
                                <span class="fw-700 text-dark ms-1">Milestour Shop</span>
                            </p>
                            <a href="{{ route('marketplace') }}" class="fs-14 fw-400" style="color:#0080fe; text-decoration:none;">Browse Store</a>
                        </div>
                    </div>
                    {{-- Brand / Category --}}
                    <div class="d-flex align-items-center bg-light p-20px rounded-2 w-100" style="gap:12px;">
                        <div class="store-logo-container w-48px h-48px bg-white border rounded d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0">
                            <i class="las la-tag fs-24 text-secondary"></i>
                        </div>
                        <div>
                            <p class="m-0 fs-14">
                                <span class="fw-400 text-secondary">Category</span>
                                <span class="fw-700 text-dark ms-1 text-capitalize">{{ $pCat }}</span>
                            </p>
                            <a href="{{ route('marketplace') }}#products-section" class="fs-14 fw-400" style="color:#0080fe; text-decoration:none;">More in {{ ucfirst($pCat) }}</a>
                        </div>
                    </div>
                </div>

                {{-- ── WARRANTY / TRUST BADGES (exact Themacphinas warranty-check-circle pattern) ── --}}
                <div class="warranty-section pb-20px">
                    <ul class="m-0 p-0 list-unstyled">
                        <li class="d-flex align-items-center">
                            <span class="d-block flex-shrink-0">
                                <img src="{{ asset('nexa-assets/img/warranty-check-circle.svg') }}" alt="warranty check circle" width="20" height="20"
                                     onerror="this.onerror=null;this.style='display:inline-block;width:20px;height:20px;background:var(--primary,#d43533);border-radius:50%;'">
                            </span>
                            <span class="d-block pl-10px pr-25px fs-14 fw-400 text-dark warranty-text">Cash on Delivery Available</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <span class="d-block flex-shrink-0">
                                <img src="{{ asset('nexa-assets/img/warranty-check-circle.svg') }}" alt="warranty check circle" width="20" height="20"
                                     onerror="this.onerror=null;this.style='display:inline-block;width:20px;height:20px;background:var(--primary,#d43533);border-radius:50%;'">
                            </span>
                            <span class="d-block pl-10px pr-25px fs-14 fw-400 text-dark warranty-text">Refund Available for this product</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <span class="d-block flex-shrink-0">
                                <img src="{{ asset('nexa-assets/img/warranty-check-circle.svg') }}" alt="warranty check circle" width="20" height="20"
                                     onerror="this.onerror=null;this.style='display:inline-block;width:20px;height:20px;background:var(--primary,#d43533);border-radius:50%;'">
                            </span>
                            <span class="d-block pl-10px pr-25px fs-14 fw-400 text-dark warranty-text">Free Shipping</span>
                        </li>
                    </ul>
                </div>

                {{-- ── CASHBACK GUARANTEE (exact Themacphinas Active Guarantee Card) ── --}}
                <div class="bg-light py-15px px-20px d-flex flex-wrap align-items-center justify-content-between rounded-2 mb-3" style="gap:8px;">
                    <div class="d-flex align-items-center">
                        <div class="h-40px rounded-1 d-flex align-items-center justify-content-center overflow-hidden">
                            <img src="{{ asset('nexa-assets/img/cashback-gurantee-logo.svg') }}" alt="cashback-gurantee-logo" class="img-fluid w-100 h-100"
                                 onerror="this.onerror=null;this.src='';this.alt='';this.parentElement.innerHTML='<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'40\' height=\'40\' viewBox=\'0 0 24 24\' fill=\'none\'><circle cx=\'12\' cy=\'12\' r=\'11\' stroke=\'#d43533\' stroke-width=\'1.5\'/><path d=\'M8 12l3 3 5-5\' stroke=\'#d43533\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'/></svg>';">
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-shrink-0">
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#refund-note-modal" class="fs-14 fw-400 text-blue" style="color:#0080fe;text-decoration:none;">View Notes</a>
                        <span class="fs-14 text-secondary mx-2">|</span>
                        <a href="{{ route('privacy-policy') }}" target="_blank" class="fs-14 fw-400 text-blue flex-shrink-0" style="color:#0080fe;text-decoration:none;">View Policy</a>
                    </div>
                </div>

            </div>{{-- /col right --}}
        </div>
    </div>
</div>

{{-- ============ NAV TABS (exact Themacphinas tab structure) ============ --}}
<div class="product-details-nav-tab mb-5">
    <div class="nav-tab-header">
        <div class="container mb-0">
            <div class="tab-scroll-wrapper">
                <ul id="tabLinks" class="m-0 p-0 d-flex position-relative">
                    <li><a href="#description" class="nav-link">Description</a></li>
                    <li><a href="#reviewsRatings" class="nav-link">Reviews</a></li>
                    <li><a href="#product_query" class="nav-link">Queries</a></li>
                    <li><a href="#frequentlyBought" class="nav-link">Frequently Bought</a></li>
                    <li><a href="#fromSeller" class="nav-link">More from Seller</a></li>
                    <li><a href="#relatedProduct" class="nav-link">Related Products</a></li>
                    <span class="tab-underline"></span>
                </ul>
            </div>
        </div>
    </div>

    <div class="container mt-4">

        {{-- Description --}}
        <section id="description" class="mb-4">
            <div class="py-4 px-4 border bg-white rounded" style="border-color:#e8e8e8 !important;">
                <h4 class="fs-18 fw-700 text-dark mb-3">Description</h4>
                @if($pDesc)
                <div class="fs-14 text-dark" style="line-height:1.8;">{!! $pDesc !!}</div>
                @else
                <div class="fs-14 text-dark" style="line-height:1.8;">
                    <p><strong>{{ $pName }}</strong> — premium quality {{ $pCat }} crafted for the modern explorer.</p>
                    <p>Carefully selected by the Milestour team for durability, comfort, and travel-readiness.</p>
                    <ul>
                        <li>High-quality materials built to last</li>
                        <li>Lightweight design optimized for travel</li>
                        <li>Fast worldwide shipping</li>
                        <li>Backed by our 30-day return policy</li>
                    </ul>
                </div>
                @endif
            </div>
        </section>

        {{-- ── REVIEWS & RATINGS (exact Themacphinas review_section structure) ── --}}
        <section id="reviewsRatings" class="mb-4">
            <div class="reviews-ratings-container py-20px px-30px border bg-white border-light-gray rounded-2">
                <p class="fs-20 fw-bold text-dark">Reviews &amp; Ratings</p>
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div class="d-flex flex-wrap align-items-center">
                        <h4 class="my-0 mr-4 fs-48 fw-bold text-dark">{{ number_format($pRating, 1) }}</h4>
                        <div class="d-flex align-items-center">
                            <div class="rating d-flex align-items-center mr-2" style="gap:2px;">
                                @for($s=1;$s<=5;$s++)
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $s <= round($pRating) ? '#f3af3d' : '#dfdfe6' }}"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                @endfor
                            </div>
                            <p class="m-0 fs-14 fw-bold text-dark">Total Reviews <span>{{ number_format($pReviews) }}</span></p>
                        </div>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <button type="button" class="py-20px px-30px fs-14 fw-bold text-dark rounded-2 border border-light-gray d-flex align-items-center bg-white has-transition" style="gap:6px;">
                            <span>Rate this Product</span>
                            <i class="las la-long-arrow-alt-right fs-20 mt-1"></i>
                        </button>
                    </div>
                </div>
                {{-- Filter bar --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                    <div>
                        <span class="fs-14 fw-400 text-secondary">Filter by Star Rating</span>
                        <div class="filter-rating-wrapper d-flex align-items-center mt-2">
                            @foreach([5,4,3,2,1] as $star)
                            <label data-value="{{ $star }}" class="rating-point w-40px h-40px d-flex align-items-center justify-content-center rounded-1 border bg-white cursor-pointer" style="border-color:#dee2e6;">
                                <input type="radio" name="ratingFilter" value="{{ $star }}" style="display:none;">
                                <div class="d-flex align-items-center">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#292933"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                    <span class="fs-14 fw-400 text-dark pl-1 mt-1">{{ $star }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                {{-- Empty state --}}
                @if($pReviews == 0)
                <div class="text-center py-4">
                    <h5 class="fs-16 fw-bold text-secondary">No reviews yet. Be the first!</h5>
                    <svg xmlns="http://www.w3.org/2000/svg" height="48px" viewBox="0 -960 960 960" width="48px" fill="#e3e3e3"><path d="M480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-400Zm0 340q142.38 0 241.19-98.81Q820-337.63 820-480q0-142.38-98.81-241.19T480-820q-142.37 0-241.19 98.81Q140-622.38 140-480q0 142.37 98.81 241.19Q337.63-140 480-140Z"/></svg>
                </div>
                @endif
                <div class="reviews-area"></div>
            </div>
        </section>

        {{-- ── PRODUCT QUERIES (exact Themacphinas product_queries structure) ── --}}
        <section id="product_query" class="mb-4">
            <div class="product-queries-container py-20px px-30px border bg-white border-light-gray rounded-2">
                <p class="fs-20 fw-bold text-dark">Product Queries</p>
                <div class="mb-2 bg-white">
                    @auth
                    <div class="query product-queries form px-3 py-3 border border-light-gray rounded-2 mt-3">
                        <form action="#" method="POST" onsubmit="event.preventDefault(); mpSubmitQuery(this);">
                            @csrf
                            <input type="hidden" name="product_slug" value="{{ $pSlug }}">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-9 col-lg-10">
                                    <textarea class="form-control border-0 px-0" rows="3" name="question" placeholder="Write your question here . . ."></textarea>
                                </div>
                                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                                    <button type="submit" class="text-white text-center fs-14 fw-bold w-100 py-2 rounded-1 border-0" style="background:var(--primary,#d43533);">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    @else
                    <p class="fs-14 fw-400 mb-0 mt-3"><a href="{{ route('login') }}">Login</a> or <a href="{{ route('register') }}">Register</a> to submit your questions to seller</p>
                    @endauth
                    <div class="mt-4 queries-area">
                        <p class="fs-14 text-secondary text-center py-3">No queries yet for this product.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── FREQUENTLY BOUGHT TOGETHER (exact Themacphinas frequently_bought_together structure) ── --}}
        <section id="frequentlyBought" class="mb-4">
            <div class="frequently-bought-container py-20px px-30px border bg-white border-light-gray rounded-2">
                <p class="fs-20 fw-bold text-dark">Frequently Bought Together</p>
                @if($related->count() > 0)
                <div class="d-flex flex-wrap" style="gap:16px;">
                    @foreach($related->take(6) as $fp)
                    @php
                        $fpName  = is_object($fp) ? $fp->name  : $fp['name'];
                        $fpImg   = is_object($fp) ? $fp->image  : ($fp['image_url'] ?? '');
                        $fpPrice = is_object($fp) ? $fp->price  : $fp['price'];
                        $fpOld   = is_object($fp) ? $fp->original_price : ($fp['original_price'] ?? null);
                        $fpSlug  = is_object($fp) ? $fp->slug : \Illuminate\Support\Str::slug($fpName);
                    @endphp
                    <div class="fb-card">
                        <div class="rounded-2 overflow-hidden position-relative" style="width:140px;height:140px;">
                            <a href="{{ route('marketplace.product.show', $fpSlug) }}">
                                <img src="{{ $fpImg }}" alt="{{ $fpName }}" style="width:100%;height:100%;object-fit:cover;">
                            </a>
                        </div>
                        <div class="mt-2">
                            <h3 class="fw-400 fs-13 text-dark mb-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <a href="{{ route('marketplace.product.show', $fpSlug) }}" class="text-reset">
                                    {{ $fpName }}
                                </a>
                            </h3>
                            <div class="fw-700 fs-14">
                                <span>${{ number_format($fpPrice, 2) }}</span>
                                @if($fpOld && $fpOld != $fpPrice)
                                <del class="fw-700 opacity-60 ml-1">${{ number_format($fpOld, 2) }}</del>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-3">
                    <h5 class="fs-16 fw-bold text-secondary">No frequently bought products found!</h5>
                </div>
                @endif
            </div>
        </section>

        {{-- ── MORE FROM SELLER (exact Themacphinas from_this_seller structure) ── --}}
        <section id="fromSeller" class="mb-4">
            <div class="frequently-bought-container py-20px px-30px border bg-white border-light-gray rounded-2">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <p class="fs-20 fw-bold text-dark m-0">Products from this Seller</p>
                    <a href="{{ route('marketplace') }}" class="text-white bg-dark d-flex align-items-center px-3 py-1 rounded" style="gap:4px; text-decoration:none;">
                        <i class="las la-angle-right fs-20 fw-600"></i>
                        <span class="fs-12">View All</span>
                    </a>
                </div>
                @if($related->count() > 0)
                <div class="d-flex flex-wrap" style="gap:16px;">
                    @foreach($related->take(6) as $sp)
                    @php
                        $spName  = is_object($sp) ? $sp->name  : $sp['name'];
                        $spImg   = is_object($sp) ? $sp->image  : ($sp['image_url'] ?? '');
                        $spPrice = is_object($sp) ? $sp->price  : $sp['price'];
                        $spOld   = is_object($sp) ? $sp->original_price : ($sp['original_price'] ?? null);
                        $spSlug  = is_object($sp) ? $sp->slug : \Illuminate\Support\Str::slug($spName);
                    @endphp
                    <div class="fb-card">
                        <div class="rounded-2 overflow-hidden" style="width:140px;height:140px;">
                            <a href="{{ route('marketplace.product.show', $spSlug) }}">
                                <img src="{{ $spImg }}" alt="{{ $spName }}" style="width:100%;height:100%;object-fit:cover;">
                            </a>
                        </div>
                        <div class="mt-2">
                            <h3 class="fw-400 fs-13 text-dark mb-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <a href="{{ route('marketplace.product.show', $spSlug) }}" class="text-reset">{{ $spName }}</a>
                            </h3>
                            <div class="fw-700 fs-14">
                                <span>${{ number_format($spPrice, 2) }}</span>
                                @if($spOld && $spOld != $spPrice)
                                <del class="fw-700 opacity-60 ml-1">${{ number_format($spOld, 2) }}</del>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-3"><h5 class="fs-16 fw-bold text-dark">No products from this seller found!</h5></div>
                @endif
            </div>
        </section>

        {{-- Related Products --}}
        <section id="relatedProduct" class="mb-5">
            <div class="py-4 px-4 border bg-white rounded" style="border-color:#e8e8e8 !important;">
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <h4 class="fs-18 fw-700 text-dark m-0">Related Products</h4>
                    <a href="{{ route('marketplace') }}" class="ms-auto fs-12 fw-700 text-primary text-decoration-none">View More</a>
                </div>
                @if($related->count() > 0)
                <div class="row g-3">
                    @foreach($related->take(6) as $rp)
                    @php
                        $rpName  = is_object($rp) ? $rp->name  : $rp['name'];
                        $rpImg   = is_object($rp) ? $rp->image  : ($rp['image_url'] ?? '');
                        $rpPrice = is_object($rp) ? $rp->price  : $rp['price'];
                        $rpOld   = is_object($rp) ? $rp->original_price : ($rp['original_price'] ?? null);
                        $rpSlug  = is_object($rp) ? $rp->slug : \Illuminate\Support\Str::slug($rpName);
                    @endphp
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('marketplace.product.show', $rpSlug) }}" class="d-block text-decoration-none">
                            <div class="rp-card">
                                <div class="rp-img"><img src="{{ $rpImg }}" alt="{{ $rpName }}"></div>
                                <div class="p-2 text-center">
                                    <h3 class="fw-400 fs-13 text-dark mb-0" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:35px;">{{ $rpName }}</h3>
                                    <div class="mt-2">
                                        @if($rpOld)<del class="fs-11 text-secondary me-1">${{ number_format($rpOld,2) }}</del>@endif
                                        <span class="fw-700 fs-14 text-dark">${{ number_format($rpPrice,2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-center text-secondary py-4">No related products found.</p>
                @endif
            </div>
        </section>

    </div>
</div>

{{-- ── ADDED TO CART MODAL (exact Themacphinas addedToCart.blade.php) ── --}}
<div class="modal fade" id="mp-added-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body px-4 py-5">
                {{-- success bar --}}
                <div class="d-flex align-items-center justify-content-center mb-4 mt-3 py-3 px-3 rounded-1 success-bar">
                    <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#50cd89"><path d="M480-62q-87 0-162.99-32.58-75.98-32.59-132.91-89.52-56.93-56.93-89.52-132.91Q62-393 62-480q0-88 32.58-163.49 32.59-75.48 89.52-132.41 56.93-56.93 132.91-89.52Q393-898 480-898q63 0 120 17t107 50l-87 87q-31-18-66.34-27-35.33-9-73.66-9-125.01 0-212.51 87Q180-606 180-480t87.49 213q87.49 87 212.5 87t212.51-87Q780-354 780-480q0-14.66-2-28.82-2-14.17-5-28.18l96-96q15 35 22 73.45 7 38.46 7 79.12 0 87.43-32.58 163.42-32.59 75.98-89.52 132.91-56.93 56.93-132.41 89.52Q568-62 480-62Zm-58-225L246-463l79-80 98 98 396-396 79 79-476 475Z"/></svg>
                    <span class="fs-16 fw-600 pl-2" style="color:#50cd89;margin-top:3px;">Item successfully added to your cart!</span>
                </div>
                {{-- product info --}}
                <div class="d-flex pb-4" style="gap:16px;border-bottom:1px dashed #e8e8e8;">
                    <img id="mp-added-img" src="" alt="Product Image" style="width:120px;height:120px;object-fit:cover;border-radius:6px;flex-shrink:0;">
                    <div class="d-flex flex-column justify-content-between">
                        <h6 class="fs-14 fw-400 m-0" id="mp-added-name" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"></h6>
                        <div id="mp-added-variant" class="fs-12 text-secondary mt-1"></div>
                        <div class="mt-2">
                            <p class="m-0 py-1">
                                <span class="fs-14 fw-400 text-secondary">Quantity </span>
                                <span class="fs-14 fw-600 text-dark" id="mp-added-qty">1</span>
                            </p>
                            <span class="fs-14 text-secondary fw-400">Price</span>
                            <div class="fs-16 fw-600 text-dark"><strong id="mp-added-price"></strong></div>
                        </div>
                    </div>
                </div>
                {{-- action buttons --}}
                <div class="pt-4">
                    <div class="row" style="gap:0;">
                        <div class="col-sm-6 mb-2 mb-sm-0">
                            <a href="{{ route('marketplace.cart') }}" id="mp-modal-view-cart" class="btn btn-block rounded-1 text-white fw-700 fs-14" style="background:#6c757d;">View Cart</a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('marketplace.cart') }}" id="mp-modal-checkout" class="btn btn-block rounded-1 fw-700 fs-14" style="background:var(--primary,#d43533);color:#fff;">Proceed to Checkout</a>
                        </div>
                        <div class="col-12 mt-2">
                            <button class="btn border w-100 rounded-1 fs-14 text-secondary" data-dismiss="modal" onclick="mpCloseModal('mp-added-modal')">Back to shopping</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── LOADING MODAL (exact Themacphinas loading_modal) ── --}}
<div class="modal fade" id="mp-loading-modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-body text-center p-5">
                <div class="mb-4">
                    <h5>Processing ...</h5>
                    <div class="loading-bar" style="width:250px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── REFUND NOTE MODAL ── --}}
<div class="modal fade" id="refund-note-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-16 fw-700">Refund &amp; Cashback Notes</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body fs-14 text-dark" style="line-height:1.8;">
                <p>Our cashback and money-back guarantee applies to eligible products purchased through Milestour Marketplace. Please review our return policy for full details on eligibility, timelines, and process.</p>
                <ul>
                    <li>Refund requests must be submitted within 7 days of delivery.</li>
                    <li>Item must be unused and in original packaging.</li>
                    <li>Cashback is processed within 3–5 business days after approval.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <a href="{{ route('privacy-policy') }}" target="_blank" class="btn btn-sm" style="color:#0080fe;">View Full Policy</a>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

</div>{{-- /product-details --}}
@endsection

@push('scripts')
<script src="{{ asset('nexa-assets/js/vendors.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Swiper
    var thumbSwiper = new Swiper('.thumb-slider', {
        direction: 'vertical', slidesPerView: 5, spaceBetween: 10,
        watchSlidesProgress: true,
        breakpoints: {
            0:   { direction: 'horizontal', slidesPerView: 3, spaceBetween: 8 },
            768: { direction: 'vertical',   slidesPerView: 5, spaceBetween: 10 }
        }
    });
    var mainSwiper = new Swiper('.main-slider', {
        spaceBetween: 10,
        thumbs: { swiper: thumbSwiper },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
    });

    // Thumb nav buttons
    var btnUp   = document.querySelector('.thumb-btn-up');
    var btnDown = document.querySelector('.thumb-btn-down');
    if (btnUp)   btnUp.addEventListener('click',  function(e){ e.preventDefault(); thumbSwiper.slidePrev(); });
    if (btnDown) btnDown.addEventListener('click', function(e){ e.preventDefault(); thumbSwiper.slideNext(); });

    // Lightbox
    document.querySelectorAll('.woodmart-show-product-gallery').forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            var img = el.closest('.swiper-slide').querySelector('.lightbox-source');
            if (!img) return;
            var ov = document.createElement('div');
            ov.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:zoom-out;';
            var pic = document.createElement('img');
            pic.src = img.src;
            pic.style.cssText = 'max-width:90vw;max-height:90vh;border-radius:8px;';
            ov.appendChild(pic);
            ov.addEventListener('click', function(){ document.body.removeChild(ov); });
            document.body.appendChild(ov);
        });
    });

    // Flash sale countdown
    document.querySelectorAll('.flashSaleCountdown').forEach(function(el) {
        var endDate = new Date(el.dataset.endDate.replace(/-/g, '/'));
        function updateFlash() {
            var diff = Math.max(0, Math.floor((endDate - Date.now()) / 1000));
            if (diff === 0) { el.textContent = 'Sale ended'; return; }
            var h = String(Math.floor(diff / 3600)).padStart(2,'0');
            var m = String(Math.floor((diff % 3600) / 60)).padStart(2,'0');
            var s = String(diff % 60).padStart(2,'0');
            el.textContent = h + ':' + m + ':' + s;
            setTimeout(updateFlash, 1000);
        }
        updateFlash();
    });

    // Nav tabs scrollspy
    var navLinks   = document.querySelectorAll('#tabLinks .nav-link');
    var underline  = document.querySelector('.tab-underline');
    var tabWrapper = document.querySelector('.tab-scroll-wrapper');
    function moveUnderline(link) {
        if (!link || !underline) return;
        var rect = link.getBoundingClientRect();
        var pr   = link.parentElement.parentElement.getBoundingClientRect();
        underline.style.width = rect.width + 'px';
        underline.style.left  = (rect.left - pr.left) + 'px';
        if (tabWrapper) tabWrapper.scrollTo({ left: link.offsetLeft - 50, behavior: 'smooth' });
    }
    navLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var t = document.querySelector(this.getAttribute('href'));
            if (t) window.scrollTo({ top: t.getBoundingClientRect().top + window.pageYOffset - 150, behavior: 'smooth' });
            moveUnderline(this);
        });
    });
    window.addEventListener('scroll', function() {
        var pos = window.scrollY + 120;
        document.querySelectorAll('section[id]').forEach(function(sec) {
            if (pos >= sec.offsetTop && pos < sec.offsetTop + sec.offsetHeight) {
                var lnk = document.querySelector('#tabLinks a[href="#' + sec.id + '"]');
                if (lnk) moveUnderline(lnk);
            }
        });
    });
    if (navLinks[0]) setTimeout(function(){ moveUnderline(navLinks[0]); }, 100);

    // Randomise viewer count
    var vcEl = document.getElementById('mp-viewer-count');
    if (vcEl) {
        function randViewers() {
            vcEl.textContent = Math.floor(Math.random() * 28) + 5;
            setTimeout(randViewers, Math.floor(Math.random() * 8000) + 4000);
        }
        randViewers();
    }
});

// Pulse animation
var style = document.createElement('style');
style.textContent = '@keyframes pulse-ring{0%{box-shadow:0 0 0 0 rgba(40,167,69,.6)}70%{box-shadow:0 0 0 8px rgba(40,167,69,0)}100%{box-shadow:0 0 0 0 rgba(40,167,69,0)}}';
document.head.appendChild(style);

var MP_UNIT_PRICE = {{ $pPrice }};
var MP_OLD_PRICE  = {{ $pOld ?? 'null' }};
var MP_PRODUCT_IMG = '{{ $pImg }}';
var MP_PRODUCT_NAME = '{{ addslashes($pName) }}';
var MP_CART_KEY = 'mp_cart';

// ── Cart helpers (session-based localStorage cart) ──
function mpGetCart() {
    try { return JSON.parse(localStorage.getItem(MP_CART_KEY) || '[]'); } catch(e){ return []; }
}
function mpSaveCart(cart) {
    localStorage.setItem(MP_CART_KEY, JSON.stringify(cart));
    mpUpdateCartBadge();
}
function mpUpdateCartBadge() {
    var cart = mpGetCart();
    var count = cart.reduce(function(s,i){ return s + (i.qty||1); }, 0);
    document.querySelectorAll('.mp-cart-badge').forEach(function(el){ el.textContent = count; el.style.display = count > 0 ? '' : 'none'; });
}
mpUpdateCartBadge();

function mpGetSelectedVariant() {
    var parts = [];
    document.querySelectorAll('[name^="variant_"]:checked').forEach(function(el){
        var attrName = el.name.replace('variant_','');
        parts.push(el.value);
    });
    return parts.join(' / ');
}

function mpVariantChange() {
    var variant = mpGetSelectedVariant();
    var el = document.getElementById('selected_variant');
    if (el) el.textContent = variant;
    var summary = document.getElementById('mp-variant-summary');
    if (summary) summary.style.display = variant ? '' : 'none';
}
// init variant display
mpVariantChange();

function mpQty(delta) {
    var el  = document.getElementById('mp-qty');
    var val = parseInt(el.value) + delta;
    val = Math.max(1, Math.min(parseInt(el.max) || 99, val));
    el.value = val;
    var priceEl = document.getElementById('chosen_price');
    if (priceEl) priceEl.textContent = '$' + (MP_UNIT_PRICE * val).toFixed(2);
    var oldEl = document.getElementById('chosen_old_price');
    if (oldEl && MP_OLD_PRICE) oldEl.textContent = '$' + (MP_OLD_PRICE * val).toFixed(2);
    var countEl = document.getElementById('mp-cart-count');
    if (countEl) countEl.textContent = '(' + String(val).padStart(2,'0') + ')';
}

function mpOpenModal(id) {
    var m = document.getElementById(id);
    if (!m) return;
    m.classList.add('show');
    m.style.cssText = 'display:flex;align-items:center;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;';
    document.body.style.overflow = 'hidden';
}
function mpCloseModal(id) {
    var m = document.getElementById(id);
    if (!m) return;
    m.classList.remove('show');
    m.style.display = 'none';
    document.body.style.overflow = '';
}
// close on backdrop click
document.querySelectorAll('#mp-added-modal, #mp-loading-modal, #refund-note-modal').forEach(function(m){
    m.addEventListener('click', function(e){ if(e.target === m) mpCloseModal(m.id); });
});
document.querySelectorAll('[data-dismiss="modal"]').forEach(function(b){
    b.addEventListener('click', function(){
        var m = b.closest('.modal'); if(m) mpCloseModal(m.id);
    });
});
document.querySelectorAll('[data-target="#refund-note-modal"]').forEach(function(b){
    b.addEventListener('click', function(e){ e.preventDefault(); mpOpenModal('refund-note-modal'); });
});

function mpAddToCart() {
    // Step 1: show loading
    mpOpenModal('mp-loading-modal');

    setTimeout(function(){
        mpCloseModal('mp-loading-modal');

        // persist to localStorage cart
        var qty = parseInt(document.getElementById('mp-qty').value) || 1;
        var variant = mpGetSelectedVariant();
        var cart = mpGetCart();
        var key = '{{ $pSlug }}' + (variant ? '__' + variant : '');
        var existing = cart.find(function(i){ return i.key === key; });
        if (existing) { existing.qty += qty; }
        else { cart.push({ key: key, slug: '{{ $pSlug }}', name: MP_PRODUCT_NAME, img: MP_PRODUCT_IMG, price: MP_UNIT_PRICE, qty: qty, variant: variant }); }
        mpSaveCart(cart);

        // populate added-modal
        document.getElementById('mp-added-img').src = MP_PRODUCT_IMG;
        document.getElementById('mp-added-name').textContent = MP_PRODUCT_NAME;
        document.getElementById('mp-added-qty').textContent = qty;
        document.getElementById('mp-added-price').textContent = '$' + (MP_UNIT_PRICE * qty).toFixed(2);
        var vEl = document.getElementById('mp-added-variant');
        if (vEl) vEl.textContent = variant ? 'Variation: ' + variant : '';

        mpOpenModal('mp-added-modal');
    }, 800);
}

function mpBuyNow() {
    // Show the modal immediately with spinner (exact Themacphinas buyNow behavior)
    var modal = document.getElementById('mp-added-modal');
    var modalBody = modal ? modal.querySelector('.modal-body') : null;
    if (modalBody) {
        // Step 1: show spinner only
        modalBody.innerHTML =
            '<div class="text-center py-5">'+
                '<div style="display:inline-block;width:40px;height:40px;border:4px solid #e8e8e8;border-top-color:#9d9da6;border-radius:50%;animation:mp-spin 0.8s linear infinite;"></div>'+
            '</div>';
    }
    mpOpenModal('mp-added-modal');

    setTimeout(function(){
        // Step 2: add to cart
        var qty = parseInt(document.getElementById('mp-qty').value) || 1;
        var variant = mpGetSelectedVariant();
        var cart = mpGetCart();
        var key = '{{ $pSlug }}' + (variant ? '__' + variant : '');
        var existing = cart.find(function(i){ return i.key === key; });
        if (existing) { existing.qty += qty; }
        else { cart.push({ key: key, slug: '{{ $pSlug }}', name: MP_PRODUCT_NAME, img: MP_PRODUCT_IMG, price: MP_UNIT_PRICE, qty: qty, variant: variant }); }
        mpSaveCart(cart);

        // Step 3: populate modal body with exact Themacphinas addedToCart layout
        if (modalBody) {
            modalBody.innerHTML =
                '<div class="d-flex align-items-center justify-content-center mb-4 mt-3 py-3 px-3 rounded-1" style="background:#e8fff3;">'+
                    '<svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#50cd89"><path d="M480-62q-87 0-162.99-32.58-75.98-32.59-132.91-89.52-56.93-56.93-89.52-132.91Q62-393 62-480q0-88 32.58-163.49 32.59-75.48 89.52-132.41 56.93-56.93 132.91-89.52Q393-898 480-898q63 0 120 17t107 50l-87 87q-31-18-66.34-27-35.33-9-73.66-9-125.01 0-212.51 87Q180-606 180-480t87.49 213q87.49 87 212.5 87t212.51-87Q780-354 780-480q0-14.66-2-28.82-2-14.17-5-28.18l96-96q15 35 22 73.45 7 38.46 7 79.12 0 87.43-32.58 163.42-32.59 75.98-89.52 132.91-56.93 56.93-132.41 89.52Q568-62 480-62Zm-58-225L246-463l79-80 98 98 396-396 79 79-476 475Z"/></svg>'+
                    '<span class="fs-16 fw-600 pl-2" style="color:#50cd89;margin-top:3px;">Item successfully added to your cart!</span>'+
                '</div>'+
                '<div class="d-flex pb-4" style="gap:16px;border-bottom:1px dashed #e8e8e8;">'+
                    '<img src="'+MP_PRODUCT_IMG+'" alt="Product Image" style="width:120px;height:120px;object-fit:cover;border-radius:6px;flex-shrink:0;">'+
                    '<div class="d-flex flex-column justify-content-between">'+
                        '<h6 class="fs-14 fw-400 m-0" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">'+MP_PRODUCT_NAME+'</h6>'+
                        (variant ? '<div class="fs-12 text-secondary mt-1">Variation: '+variant+'</div>' : '')+
                        '<div class="mt-2">'+
                            '<p class="m-0 py-1"><span class="fs-14 fw-400 text-secondary">Quantity </span><span class="fs-14 fw-600 text-dark">'+qty+'</span></p>'+
                            '<span class="fs-14 text-secondary fw-400">Price</span>'+
                            '<div class="fs-16 fw-600 text-dark"><strong>$'+(MP_UNIT_PRICE*qty).toFixed(2)+'</strong></div>'+
                        '</div>'+
                    '</div>'+
                '</div>'+
                '<div class="pt-4">'+
                    '<div class="row" style="gap:0;">'+
                        '<div class="col-sm-6 mb-2 mb-sm-0">'+
                            '<a href="{{ route("marketplace.cart") }}" class="btn btn-block rounded-1 fw-700 fs-14 text-white" style="background:#111;">View Cart</a>'+
                        '</div>'+
                        '<div class="col-sm-6">'+
                            '<a href="{{ route("marketplace.checkout") }}" class="btn btn-block rounded-1 fw-700 fs-14 text-white" style="background:#8b5cf6;">Proceed to Checkout</a>'+
                        '</div>'+
                        '<div class="col-12 mt-2">'+
                            '<button class="btn border w-100 rounded-1 fs-14 text-secondary" onclick="mpCloseModal(\'mp-added-modal\')">Back to shopping</button>'+
                        '</div>'+
                    '</div>'+
                '</div>';
        }

        // Step 4: auto-proceed to cart after 3 seconds (exact Themacphinas behavior)
        setTimeout(function(){
            window.location.href = '{{ route("marketplace.cart") }}';
        }, 3000);

    }, 800);
}

function mpSubmitQuery(form) {
    var ta = form.querySelector('textarea');
    if (!ta || !ta.value.trim()) { alert('Please enter your question.'); return; }
    var btn = form.querySelector('button[type=submit]');
    btn.disabled = true; btn.textContent = 'Submitting...';
    setTimeout(function(){
        btn.disabled = false; btn.textContent = 'Submit';
        ta.value = '';
        var area = document.querySelector('.queries-area');
        if (area) { area.innerHTML = '<p class="fs-14 text-secondary text-center py-2">Your question has been submitted. The seller will respond shortly.</p>'; }
    }, 800);
}

document.querySelectorAll('.mp-wishlist-toggle').forEach(function(btn) {
    btn.addEventListener('click', function() {
        this.classList.toggle('active');
        var path = this.querySelector('path');
        if (path) path.setAttribute('fill', this.classList.contains('active') ? '#e74c3c' : '#9d9da6');
        var span = this.querySelector('.wishlist');
        if (span) span.textContent = this.classList.contains('active') ? 'Wishlisted' : 'Wishlist';
    });
});
function mpAddToCompare() {
    var btn = document.querySelector('button[onclick="mpAddToCompare()"]');
    if (!btn) return;
    var span = btn.querySelector('.compare');
    if (span) { span.textContent = 'Added!'; setTimeout(function(){ span.textContent = 'Compare'; }, 1800); }
}
</script>
@endpush
