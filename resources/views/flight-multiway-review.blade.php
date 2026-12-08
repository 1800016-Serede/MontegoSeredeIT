@extends('layout.mainlayout')

@section('content')
<div class="container py-5">
    <h3 class="mb-4">Multi-city selection review</h3>

    @if(!empty($selected))
        <div class="list-group mb-4">
            @foreach($selected as $idx => $leg)
                <div class="list-group-item">
                    <h5 class="mb-1">Flight {{ $idx+1 }}</h5>
                    <p class="mb-1">Provider: {{ $leg['provider'] }} — Flight ID: {{ $leg['flightId'] }}</p>
                    <small>Selected at: {{ $leg['selected_at'] }}</small>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">No flights selected yet.</div>
    @endif

    @if(!empty($pending))
        <div class="alert alert-warning">There are {{ count($pending) }} remaining leg(s) to select.</div>
    @endif

    <div class="d-flex gap-2">
        <a href="{{ route('index') }}" class="btn btn-secondary">Back to search</a>
        <a href="{{ route('flight-list') }}" class="btn btn-primary">Search flights again</a>
    </div>
</div>
@endsection