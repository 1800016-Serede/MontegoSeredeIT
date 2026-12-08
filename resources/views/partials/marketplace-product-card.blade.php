{{-- partials/marketplace-product-card.blade.php --}}
@php
    $badgeColors = [
        'Sale'        => 'bg-danger',
        'New'         => 'bg-success',
        'Best Seller' => 'bg-warning text-dark',
        'Hot'         => 'bg-orange',
        '-38%'        => 'bg-danger',
        '-40%'        => 'bg-danger',
        '-43%'        => 'bg-danger',
    ];
    $badgeClass = $badgeColors[$product['badge'] ?? ''] ?? 'bg-secondary';
    $discount = isset($product['original']) && $product['original']
        ? round((1 - $product['price'] / $product['original']) * 100)
        : null;
@endphp
<div class="card border-0 h-100 mp-product-card" style="border-radius:14px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 10px 28px rgba(0,0,0,.14)';" onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(0,0,0,.08)';">

    {{-- Image --}}
    <div class="position-relative" style="height:180px;overflow:hidden;">
        <a href="{{ url('marketplace/product') }}">
            <img src="{{ $product['img'] }}" style="width:100%;height:100%;object-fit:cover;transition:transform .4s;" onmouseover="this.style.transform='scale(1.06)';" onmouseout="this.style.transform='';" alt="{{ $product['name'] }}">
        </a>

        {{-- Badge --}}
        @if(!empty($product['badge']))
        <span class="position-absolute top-0 start-0 m-2 badge {{ $badgeClass }} fs-11 fw-semibold">{{ $product['badge'] }}</span>
        @elseif($discount)
        <span class="position-absolute top-0 start-0 m-2 badge bg-danger fs-11 fw-semibold">-{{ $discount }}%</span>
        @endif

        {{-- Wishlist --}}
        <button class="mp-wishlist-btn position-absolute top-0 end-0 m-2 border-0 rounded-circle d-flex align-items-center justify-content-center text-secondary" style="width:34px;height:34px;background:rgba(255,255,255,.9);transition:color .2s;cursor:pointer;" title="Add to wishlist">
            <i class="isax isax-heart fs-16"></i>
        </button>

        @if(!empty($hot))
        <div class="position-absolute bottom-0 start-0 end-0 py-1 text-center" style="background:linear-gradient(transparent,rgba(0,0,0,.5));">
            <span class="text-white fs-11 fw-semibold">🔥 Flash Deal</span>
        </div>
        @endif
    </div>

    {{-- Body --}}
    <div class="card-body p-3 d-flex flex-column">
        <a href="{{ url('marketplace/product') }}" class="text-decoration-none text-dark fw-semibold fs-13 mb-1 d-block" style="line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $product['name'] }}</a>

        {{-- Rating --}}
        <div class="d-flex align-items-center gap-1 mb-2">
            @for($i=1;$i<=5;$i++)
                <i class="fa-solid fa-star fs-10 {{ $i <= round($product['rating']) ? 'text-warning' : 'text-muted opacity-25' }}"></i>
            @endfor
            <span class="fs-11 text-muted ms-1">({{ $product['reviews'] }})</span>
        </div>

        {{-- Price --}}
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="fw-bold fs-16 text-dark">${{ number_format($product['price'], 2) }}</span>
            @if(!empty($product['original']))
            <del class="fs-12 text-muted">${{ number_format($product['original'], 2) }}</del>
            @endif
        </div>

        <button class="btn btn-primary btn-sm rounded-pill w-100 mt-auto mp-add-cart-btn fs-12 fw-semibold">
            <i class="isax isax-shopping-cart me-1"></i> Add to Cart
        </button>
    </div>
</div>
