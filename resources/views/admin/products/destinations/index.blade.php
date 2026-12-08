@extends('layout.mainlayout')

@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Destinations</h4>
                    <p class="fs-14 text-gray-6 mb-0">Destinations synced from the tours provider and used across the site.</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Currency</th>
                                    <th>Time zone</th>
                                    <th>Coordinates</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($destinations as $destination)
                                    <tr>
                                        <td class="fw-medium">{{ $destination->name }}</td>
                                        <td class="text-gray-6 text-capitalize">{{ $destination->type ?: '—' }}</td>
                                        <td class="text-gray-6">{{ $destination->currencyCode ?: '—' }}</td>
                                        <td class="text-gray-6">{{ $destination->timeZone ?: '—' }}</td>
                                        <td class="text-gray-6">
                                            @if ($destination->latitude && $destination->longitude)
                                                {{ number_format((float) $destination->latitude, 3) }},
                                                {{ number_format((float) $destination->longitude, 3) }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <h6 class="mb-1">No destinations synced</h6>
                                            <p class="fs-14 text-gray-6 mb-0">Run a provider sync to pull destinations in.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if (method_exists($destinations, 'links'))
                    <div class="card-footer bg-white">{{ $destinations->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
