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
                            <h4 class="card-title mb-0">API Providers Management</h4>
                            <a href="{{ route('admin.providers.create') }}" class="btn btn-primary">Add New Provider</a>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Endpoint</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($providers as $provider)
                                        <tr>
                                            <td>{{ $provider->name }}</td>
                                            <td>{{ ucfirst($provider->type) }}</td>
                                            <td>
                                                <span class="badge {{ $provider->is_active ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $provider->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>{{ $provider->endpoint ?: 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('admin.providers.show', $provider) }}" class="btn btn-sm btn-info">View</a>
                                                <a href="{{ route('admin.providers.edit', $provider) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('admin.providers.destroy', $provider) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                                <button class="btn btn-sm btn-secondary test-connection" data-provider-id="{{ $provider->id }}">Test</button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Test connection script loaded');
    const buttons = document.querySelectorAll('.test-connection');
    console.log('Found buttons:', buttons.length);

    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Button clicked');

            const providerId = this.getAttribute('data-provider-id');
            const button = this;
            const originalText = button.textContent;

            console.log('Provider ID:', providerId);

            // Show loading state
            button.textContent = 'Testing...';
            button.disabled = true;

            const url = '{{ url("admin/providers") }}/' + providerId + '/test-connection';
            console.log('Making request to:', url);

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.status === 'success') {
                    alert('✓ ' + data.message);
                } else {
                    alert('✗ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                alert('Connection test failed: ' + error.message);
            })
            .finally(() => {
                // Reset button state
                button.textContent = originalText;
                button.disabled = false;
            });
        });
    });
});
</script>
@endpush
