<?php $page="admin-providers";?>
@extends('layout.mainlayout')
@section('content')

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">API Provider Details</h4>
                            <a href="{{ route('admin.providers.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $provider->name }}</td>
                                </tr>
                                <tr>
                                    <th>Type</th>
                                    <td>{{ ucfirst($provider->type) }}</td>
                                </tr>
                                <tr>
                                    <th>API Key</th>
                                    <td>{{ $provider->api_key ? '****' . substr($provider->api_key, -4) : 'Not Set' }}</td>
                                </tr>
                                <tr>
                                    <th>API Secret</th>
                                    <td>{{ $provider->api_secret ? '****' . substr($provider->api_secret, -4) : 'Not Set' }}</td>
                                </tr>
                                <tr>
                                    <th>Endpoint</th>
                                    <td>{{ $provider->endpoint ?: 'Not Set' }}</td>
                                </tr>
                                <tr>
                                    <th>Configuration</th>
                                    <td>
                                        @if($provider->config)
                                            <pre>{{ json_encode($provider->config, JSON_PRETTY_PRINT) }}</pre>
                                        @else
                                            Not Set
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge {{ $provider->is_active ? 'badge-success' : 'badge-danger' }}">
                                            {{ $provider->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $provider->created_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $provider->updated_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </table>

                            <div class="mt-3">
                                <a href="{{ route('admin.providers.edit', $provider) }}" class="btn btn-warning">Edit</a>
                                <button class="btn btn-info test-connection" data-provider-id="{{ $provider->id }}">Test Connection</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.test-connection').addEventListener('click', function() {
        const providerId = this.getAttribute('data-provider-id');
        fetch(`{{ url('admin/providers') }}/${providerId}/test-connection`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
        })
        .catch(error => {
            alert('Connection test failed');
        });
    });
});
</script>
