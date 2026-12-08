@extends('layout.mainlayout')

@section('title', 'Sign in or Continue as Guest')

@section('content')
<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Sign in or Continue as Guest</h2>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Continue to checkout</h5>
                        <p>Select one option:</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}?redirect={{ route('checkout.traveller_details') }}" class="btn btn-outline-primary">Sign in</a>
                            <form action="{{ route('checkout.guest') }}" method="post">
                                @csrf
                                <button class="btn btn-primary">Continue as Guest</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h6>Summary</h6>
                        @if(!empty($selected))
                            @foreach($selected as $idx => $leg)
                                <div class="small">Leg {{ $idx+1 }}: {{ $leg['flight']['airline_name'] ?? $leg['flightId'] ?? '—' }} ({{ $leg['provider'] ?? '—' }})</div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection