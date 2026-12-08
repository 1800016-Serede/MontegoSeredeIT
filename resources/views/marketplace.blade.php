@extends('layout.mainlayout')

@push('styles')
<link rel="stylesheet" href="{{ asset('nexa-assets/css/vendors.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/aiz-core.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/custom-style.css') }}">
@endpush

@section('content')

@php
// Helper: get field from either Eloquent model or stdClass fallback object
function mpVal($item, string $field, $default = null) {
    if (is_array($item)) return $item[$field] ?? $default;
    return $item->$field ?? $default;
}
$heroSlides = [
    ['img'=>'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1920&q=75','bg'=>'#1a2e40'],
    ['img'=>'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=1920&q=75','bg'=>'#2c1a40'],
    ['img'=>'https://images.unsplash.com/photo-1521336575822-6da63fb45455?w=1920&q=75','bg'=>'#1a3a2c'],
];
$banners1 = [
    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=960&q=70',
    'https://images.unsplash.com/photo-1521336575822-6da63fb45455?w=960&q=70',
    'https://images.unsplash.com/photo-1578574577315-3fbeb0cecdc2?w=960&q=70',
    'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=960&q=70',
];
@endphp

{{-- ===================== HERO BANNER ===================== --}}
<div class="mp-hero-slider">
    @foreach($heroSlides as $slide)
    <div>
        <a href="#products-section" class="d-block w-100 hero-banner-wrapper" style="background:{{ $slide['bg'] }}">
            <div class="hero-banner-container overflow-hidden">
                <img class="img-fit mx-auto w-100 h-100" src="{{ $slide['img'] }}" alt="Milestour Marketplace" style="object-position:center;object-fit:cover;">
            </div>
        </a>
    </div>
    @endforeach
</div>

{{-- ===================== FLASH DEALS + TODAY'S DEALS ===================== --}}
<div class="border-bottom">
    <div class="layout-container mx-auto px-3">
        <div class="row">
            {{-- Flash Deals --}}
            <div class="col-xxl-6 py-30px flash-deals-border-right">
                <div class="row d-flex">
                    <div class="col-12 col-md-auto">
                        <a href="#products-section" class="d-block h-100">
                            <div class="img-fit w-100 rounded-2 overflow-hidden fd-banner-container" style="height:270px;max-width:270px;">
                                <img class="img-fit w-100 h-100" src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=400&q=70" alt="Flash Deal" style="object-fit:cover;">
                            </div>
                        </a>
                    </div>
                    <div class="col mt-4 mt-md-0">
                        <div class="d-flex flex-wrap align-items-start justify-content-between" style="gap:12px">
                            <div>
                                <h5 class="fs-20 fw-bold mb-1">Flash Deals</h5>
                                <div class="aiz-count-down align-items-center mb-2 mb-lg-0" data-date="{{ date('Y/m/d H:i:s', strtotime('+6 hours')) }}"></div>
                            </div>
                            <div class="mt-2">
                                <a href="#products-section" class="fs-12 fw-bold text-white bg-dark px-3 py-2 rounded-pill">View All Deals</a>
                            </div>
                        </div>
                        <div class="mp-flash-slider mt-4">
                            @forelse($flashDeals as $fp)
                            @php $fpImg = is_object($fp) ? $fp->image : ($fp['image_url'] ?? ''); $fpName = is_object($fp) ? $fp->name : $fp['name']; $fpPrice = is_object($fp) ? $fp->price : $fp['price']; $fpOld = is_object($fp) ? $fp->original_price : ($fp['original_price'] ?? null); $fpSlug = is_object($fp) ? $fp->slug : \Illuminate\Support\Str::slug($fpName); @endphp
                            <div class="text-center px-2">
                                <a href="{{ route('marketplace.product.show', $fpSlug) }}" class="d-block overflow-hidden mx-auto rounded-2" style="width:100%;max-width:120px;aspect-ratio:1/1;">
                                    <img class="w-100 h-100" src="{{ $fpImg }}" alt="{{ $fpName }}" style="object-fit:cover;">
                                </a>
                                <p class="mt-2 mb-0 text-center">
                                    <span class="fs-13 text-dark fw-bold d-block">${{ number_format($fpPrice, 2) }}</span>
                                    @if($fpOld)<del class="fs-11 text-secondary">${{ number_format($fpOld, 2) }}</del>@endif
                                </p>
                            </div>
                            @empty
                            <p class="text-muted fs-14">No flash deals right now.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Today's Deals --}}
            <div class="col-xxl-6 py-30px">
                <div class="d-flex flex-wrap align-items-start justify-content-between" style="gap:12px">
                    <div class="flex-grow-1">
                        <h5 class="fs-20 fw-bold mb-1">Today's Deals</h5>
                        <span class="fs-14 fw-400 text-muted">Best picks, lowest prices — today only</span>
                    </div>
                    <div>
                        <a href="#products-section" class="fs-12 fw-bold text-white bg-dark px-3 py-2 rounded-pill">View All</a>
                    </div>
                </div>
                <div class="mp-todays-slider mt-4">
                    @forelse($todays as $td)
                    @php $tdImg = is_object($td) ? $td->image : ($td['image_url'] ?? ''); $tdName = is_object($td) ? $td->name : $td['name']; $tdPrice = is_object($td) ? $td->price : $td['price']; $tdSlug = is_object($td) ? $td->slug : \Illuminate\Support\Str::slug($tdName); @endphp
                    <div class="text-center px-2">
                        <a href="{{ route('marketplace.product.show', $tdSlug) }}" class="d-block overflow-hidden mx-auto rounded-2" style="width:100%;max-width:120px;aspect-ratio:1/1;">
                            <img class="w-100 h-100" src="{{ $tdImg }}" alt="{{ $tdName }}" style="object-fit:cover;">
                        </a>
                        <p class="mt-2 mb-0 text-center">
                            <span class="fs-13 text-dark fw-bold">${{ number_format($tdPrice, 2) }}</span>
                        </p>
                    </div>
                    @empty
                    <p class="text-muted fs-14">No deals today.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== FEATURED CATEGORIES ===================== --}}
<div class="layout-container mx-auto px-3 py-30px">
    <div class="row gutters-16">
        <div class="col-12 col-md-auto mt-lg-4 pt-2 mb-4 mb-md-0">
            <h5 class="fs-20 fw-bold text-dark m-0">Featured Categories</h5>
            <p class="fs-14 text-muted mt-1 mb-4 mb-md-5">Shop by travel interest</p>
            <a href="#products-section" class="fs-12 fw-bold text-white bg-dark rounded-pill px-3 py-2">View All Categories</a>
        </div>
        <div class="col mt-4 mt-md-0">
            <div class="mp-categories-slider">
                @foreach($featuredCategories as $cat)
                <div class="px-2">
                    <a href="#products-section" class="d-block overflow-hidden text-center rounded-2" style="aspect-ratio:1/1;max-width:250px;margin:0 auto;">
                        <img class="w-100 h-100" src="{{ $cat['img'] }}" alt="{{ $cat['name'] }}" style="object-fit:cover;transition:transform .3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform=''">
                    </a>
                    <div class="mt-3 text-center">
                        <a href="#products-section" class="fs-13 fs-md-16 text-dark fw-semibold d-block text-truncate">{{ $cat['name'] }}</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ===================== BANNER 1 (2-wide) ===================== --}}
<div class="mp-banner1-slider">
    @foreach($banners1 as $b)
    <div>
        <a href="#products-section" class="d-block">
            <div class="banner-lg-container overflow-hidden">
                <img class="img-fit w-100 h-100" src="{{ $b }}" alt="Promo Banner" style="object-fit:cover;">
            </div>
        </a>
    </div>
    @endforeach
</div>

{{-- ===================== FEATURED PRODUCTS + BEST SELLING ===================== --}}
<div class="border-bottom">
    <div class="layout-container mx-auto px-3 feactured-best-selling-product-section">
        <div class="row">
            {{-- Featured Products --}}
            <div class="col-lg-6 py-30px featured-products-wrapper">
                <div class="d-flex flex-wrap align-items-start justify-content-between" style="gap:12px">
                    <div class="flex-grow-1">
                        <h5 class="fs-20 fw-bold mb-1">Featured Products</h5>
                        <span class="fs-14 text-muted">Handpicked essentials for every explorer</span>
                    </div>
                    <div>
                        <a href="#products-section" class="fs-12 fw-bold text-white bg-dark px-3 py-2 rounded-pill">View All</a>
                    </div>
                </div>
                <div class="mp-featured-slider mt-4">
                    @foreach($featured as $p)
                    @php $pImg=is_object($p)?$p->image:($p['image_url']??''); $pName=is_object($p)?$p->name:$p['name']; $pPrice=is_object($p)?$p->price:$p['price']; $pOld=is_object($p)?$p->original_price:($p['original_price']??null); $pSlug=is_object($p)?$p->slug:\Illuminate\Support\Str::slug($pName); @endphp
                    <div class="px-2">
                        <a href="{{ route('marketplace.product.show', $pSlug) }}" class="d-block overflow-hidden text-center rounded-2" style="aspect-ratio:1/1;max-width:300px;margin:0 auto;">
                            <img class="w-100 h-100" src="{{ $pImg }}" alt="{{ $pName }}" style="object-fit:cover;transition:transform .3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform=''">
                        </a>
                        <a href="{{ route('marketplace.product.show', $pSlug) }}" class="fs-14 text-dark d-block mt-3 product-title" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:40px;">{{ $pName }}</a>
                        <p class="mt-2 mb-0">
                            <span class="fs-16 text-dark fw-bold mr-1">${{ number_format($pPrice,2) }}</span>
                            @if($pOld)<del class="fs-13 text-secondary">${{ number_format($pOld,2) }}</del>@endif
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Best Selling --}}
            <div class="col-lg-6 py-30px best-selling-products-wrapper">
                <div class="d-flex flex-wrap align-items-start justify-content-between" style="gap:12px">
                    <div class="flex-grow-1">
                        <h5 class="fs-20 fw-bold mb-1">Best Selling</h5>
                        <span class="fs-14 text-muted">Top picks loved by travellers worldwide</span>
                    </div>
                    <div>
                        <a href="#products-section" class="fs-12 fw-bold text-white bg-dark px-3 py-2 rounded-pill">View All</a>
                    </div>
                </div>
                <div class="mp-bestsell-slider mt-4">
                    @foreach($bestSell as $p)
                    @php $pImg=is_object($p)?$p->image:($p['image_url']??''); $pName=is_object($p)?$p->name:$p['name']; $pPrice=is_object($p)?$p->price:$p['price']; $pOld=is_object($p)?$p->original_price:($p['original_price']??null); $pSlug=is_object($p)?$p->slug:\Illuminate\Support\Str::slug($pName); @endphp
                    <div class="px-2">
                        <a href="{{ route('marketplace.product.show', $pSlug) }}" class="d-block overflow-hidden text-center rounded-2" style="aspect-ratio:1/1;max-width:300px;margin:0 auto;">
                            <img class="w-100 h-100" src="{{ $pImg }}" alt="{{ $pName }}" style="object-fit:cover;transition:transform .3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform=''">
                        </a>
                        <a href="{{ route('marketplace.product.show', $pSlug) }}" class="fs-14 text-dark d-block mt-3 product-title" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:40px;">{{ $pName }}</a>
                        <p class="mt-2 mb-0">
                            <span class="fs-16 text-dark fw-bold mr-1">${{ number_format($pPrice,2) }}</span>
                            @if($pOld)<del class="fs-13 text-secondary">${{ number_format($pOld,2) }}</del>@endif
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== CATEGORY SECTIONS ===================== --}}
<div class="border-bottom">
    <div class="layout-container mx-auto px-3 mf-w-wf-bc">
        <div class="row gutters-0 mf-w-wf-bc-grid">
            @foreach($catSectionData as $cs)
            <div class="col-12 col-md-6 col-lg-6 col-xl-4 col-xxl-3">
                <h5 class="fs-20 fw-bold mb-3">{{ $cs['name'] }}</h5>
                <div class="row gutters-16 d-flex">
                    <div class="col-6 col-md-12 col-lg-6 col-xl-6 pr-lg-0 img-container-col-6">
                        <a href="#products-section" class="d-block w-100 h-100 overflow-hidden rounded-2 border" style="min-height:200px;">
                            <img class="img-fit w-100 h-100" src="{{ $cs['img'] }}" alt="{{ $cs['name'] }}" style="object-fit:cover;height:100%;transition:transform .3s;" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform=''">
                        </a>
                    </div>
                    <div class="col-6 col-md-12 col-lg-6 col-xl-6 mt-md-3 mt-lg-0">
                        <div class="row">
                            @foreach($cs['children'] as $k => $child)
                            <div class="col-12 {{ $k > 0 ? 'mt-3' : '' }}">
                                <a href="#products-section" class="text-dark text-decoration-none">
                                    <div class="bg-light rounded-2 d-flex justify-content-between overflow-hidden category-card p-3">
                                        <h5 class="fs-14 fw-semibold text-dark m-0 overflow-hidden mr-2 text-break child-cate-title">{{ $child['name'] }}</h5>
                                        <div class="w-60px h-60px overflow-hidden flex-shrink-0 d-flex align-items-center justify-content-center">
                                            <img class="img-fluid w-100 h-100" src="{{ $child['img'] }}" alt="{{ $child['name'] }}" style="object-fit:cover;">
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ===================== MEGA BANNER ===================== --}}
<a href="#products-section" class="d-block w-100 mega-banner-wrapper" style="background:#f5f5f5">
    <div class="mega-banner-container overflow-hidden">
        <img class="img-fit mx-auto w-100 h-100" src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1920&q=70" alt="Mega Banner" style="object-fit:cover;object-position:center;">
    </div>
</a>

{{-- ===================== ALL PRODUCTS GRID ===================== --}}
<div id="products-section" class="layout-container px-3 py-5 mx-auto">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:12px">
        <div>
            <h5 class="fs-20 fw-bold mb-1">All Products</h5>
            <span class="fs-14 text-muted">Curated picks for every traveller</span>
        </div>
        <a href="#products-section" class="fs-12 fw-bold text-white bg-dark px-3 py-2 rounded-pill">View All</a>
    </div>

    <div class="products-wrapper-grid">
        @foreach($allProducts as $p)
        @php
            $pName  = is_object($p) ? $p->name  : $p['name'];
            $pImg   = is_object($p) ? $p->image  : ($p['image_url'] ?? '');
            $pPrice = is_object($p) ? $p->price  : $p['price'];
            $pOld   = is_object($p) ? $p->original_price : ($p['original_price'] ?? null);
            $pDisc  = ($pOld && $pOld > $pPrice) ? '-'.round((1 - $pPrice/$pOld)*100).'%' : null;
            $pSlug  = is_object($p) ? $p->slug : \Illuminate\Support\Str::slug($pName);
        @endphp
        <div class="single-product-item">
            <div class="product-card-wrapper position-relative bg-white rounded-2 overflow-hidden border" style="border-color:#e2e8f0 !important;">
                <div class="position-relative overflow-hidden" style="aspect-ratio:1/1;">
                    <a href="{{ route('marketplace.product.show', $pSlug) }}" class="d-block h-100">
                        <img class="img-fit w-100 h-100 product-main-image" src="{{ $pImg }}" alt="{{ $pName }}" style="object-fit:cover;">
                        <img class="img-fit w-100 h-100 product-hover-image position-absolute" src="{{ $pImg }}" alt="{{ $pName }}" style="object-fit:cover;top:0;left:0;">
                    </a>
                    @if($pDisc)
                    <div class="position-absolute badges-wrapper d-flex flex-column">
                        <span class="rounded-pill bg-primary fs-11 fw-700 text-white px-2" style="padding-top:2px;padding-bottom:2px;">{{ $pDisc }}</span>
                    </div>
                    @endif
                    <div class="position-absolute product-action-icons d-flex flex-column">
                        <button class="action-icon-btn bg-white rounded-circle d-flex align-items-center justify-content-center border-0 shadow-sm" style="width:34px;height:34px;" title="Wishlist">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14.4" viewBox="0 0 16 14.4"><g transform="translate(-3.05 -4.178)"><path d="M11.3,5.507l-.247.246L10.8,5.506A4.538,4.538,0,1,0,4.38,11.919l.247.247,6.422,6.412,6.422-6.412.247-.247A4.538,4.538,0,1,0,11.3,5.507Z" fill="#919199"/></g></svg>
                        </button>
                    </div>
                    <button class="product-cart-btn position-absolute bottom-0 start-0 w-100 bg-dark text-white border-0 d-flex align-items-center justify-content-center fs-13 fw-700" style="height:35px;">
                        <span class="cart-btn-text">Add to Cart</span>
                        <span class="cart-btn-icon"><i class="las la-shopping-cart" style="font-size:1.4rem;"></i></span>
                    </button>
                </div>
                <div class="p-2 p-md-3 text-center">
                    <h3 class="fw-400 fs-13 lh-1-4 mb-0 text-truncate-2" style="min-height:35px;">
                        <a href="{{ route('marketplace.product.show', $pSlug) }}" class="text-dark">{{ $pName }}</a>
                    </h3>
                    <div class="d-flex justify-content-center align-items-center gap-1 mt-3">
                        @if($pOld)<del class="fw-400 text-secondary mr-1 fs-12">${{ number_format($pOld,2) }}</del>@endif
                        <span class="fw-700 fs-14">${{ number_format($pPrice,2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-5 mb-5 d-flex align-items-center justify-content-center">
        <button type="button" class="border border-dashed rounded-1 bg-white text-secondary fs-16 fw-bold py-3 px-5" style="min-width:300px;">
            Load More
        </button>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('nexa-assets/js/vendors.js') }}"></script>
<script>
function slickIf(sel, opts) {
    var $el = $(sel);
    if ($el.length && $el.children().length >= 1) {
        // Slick requires at least 1 child; for fade mode with 1 slide it still works
        try { $el.slick(opts); } catch(e) {}
    }
}
$(document).ready(function () {

    slickIf('.mp-hero-slider', {
        dots: false, arrows: false, autoplay: true, autoplaySpeed: 4000,
        infinite: true, slidesToShow: 1, slidesToScroll: 1, fade: true
    });

    slickIf('.mp-flash-slider', {
        dots: false, arrows: false, autoplay: true, autoplaySpeed: 3000,
        infinite: true, slidesToShow: 5, slidesToScroll: 1,
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 4 } },
            { breakpoint: 992,  settings: { slidesToShow: 3 } },
            { breakpoint: 768,  settings: { slidesToShow: 4 } },
            { breakpoint: 480,  settings: { slidesToShow: 3 } }
        ]
    });

    slickIf('.mp-todays-slider', {
        dots: false, arrows: false, autoplay: true, autoplaySpeed: 2800,
        infinite: true, slidesToShow: 7, slidesToScroll: 1,
        responsive: [
            { breakpoint: 1400, settings: { slidesToShow: 6 } },
            { breakpoint: 1200, settings: { slidesToShow: 5 } },
            { breakpoint: 992,  settings: { slidesToShow: 4 } },
            { breakpoint: 768,  settings: { slidesToShow: 4 } },
            { breakpoint: 480,  settings: { slidesToShow: 3 } }
        ]
    });

    slickIf('.mp-categories-slider', {
        dots: false, arrows: false, autoplay: true, autoplaySpeed: 3200,
        infinite: true, slidesToShow: 8, slidesToScroll: 1,
        responsive: [
            { breakpoint: 1400, settings: { slidesToShow: 6 } },
            { breakpoint: 1200, settings: { slidesToShow: 5 } },
            { breakpoint: 992,  settings: { slidesToShow: 4 } },
            { breakpoint: 768,  settings: { slidesToShow: 3 } },
            { breakpoint: 480,  settings: { slidesToShow: 3 } }
        ]
    });

    slickIf('.mp-banner1-slider', {
        dots: false, arrows: false, autoplay: true, autoplaySpeed: 4500,
        infinite: true, slidesToShow: 2, slidesToScroll: 1,
        responsive: [{ breakpoint: 576, settings: { slidesToShow: 1 } }]
    });

    slickIf('.mp-featured-slider', {
        dots: false, arrows: false, autoplay: true, autoplaySpeed: 3500,
        infinite: true, slidesToShow: 3, slidesToScroll: 1,
        responsive: [
            { breakpoint: 992, settings: { slidesToShow: 3 } },
            { breakpoint: 768, settings: { slidesToShow: 2 } },
            { breakpoint: 480, settings: { slidesToShow: 2 } }
        ]
    });

    slickIf('.mp-bestsell-slider', {
        dots: false, arrows: false, autoplay: true, autoplaySpeed: 3600,
        infinite: true, slidesToShow: 3, slidesToScroll: 1,
        responsive: [
            { breakpoint: 992, settings: { slidesToShow: 3 } },
            { breakpoint: 768, settings: { slidesToShow: 2 } },
            { breakpoint: 480, settings: { slidesToShow: 2 } }
        ]
    });

    // Countdown — exact replica of aiz-core.js AIZ.plugins.countDown()
    if ($('.aiz-count-down').length > 0) {
        $('.aiz-count-down').each(function () {
            var $this = $(this);
            var date = $this.data('date');
            $this.countdown(date).on('update.countdown', function (event) {
                $(this).html(
                    event.strftime(
                        '<div class="countdown-item"><span class="countdown-digit">%-D</span></div><span class="countdown-separator">:</span>' +
                        '<div class="countdown-item"><span class="countdown-digit">%H</span></div><span class="countdown-separator">:</span>' +
                        '<div class="countdown-item"><span class="countdown-digit">%M</span></div><span class="countdown-separator">:</span>' +
                        '<div class="countdown-item"><span class="countdown-digit">%S</span></div>'
                    )
                );
            });
        });
    }
});
</script>
@endpush
