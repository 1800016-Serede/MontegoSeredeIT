@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Complete Payment</h3>
    <p>If the payment page does not load, <a href="{{ $iframe_url }}" target="_blank">open in a new tab</a>.</p>

    <div style="width:100%; height:700px; border:1px solid #ddd;">
        <iframe src="{{ $iframe_url }}" style="width:100%; height:100%; border:0;" title="Pesapal Payment"></iframe>
    </div>

    <p class="text-muted mt-3">After completing payment you will be redirected back to the site. We will verify the payment and update your booking.</p>
</div>
@endsection
