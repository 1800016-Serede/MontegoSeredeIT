<?php
$page="admin-partners";
?>
@extends('layout.mainlayout')
@section('content')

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
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-1">Partner Airlines</h5>
                                <p class="card-text mb-0 text-muted">Manage partner logos shown in the "Flights, Hotels, Tours & More" section.</p>
                            </div>
                            <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
                                <i class="isax isax-add-circle me-1"></i> Add Partner
                            </a>
                        </div>
                        <div class="card-body">
                            @if($partners->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover" id="partners-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">#</th>
                                                <th style="width: 120px;">Logo</th>
                                                <th>Name</th>
                                                <th>Website</th>
                                                <th style="width: 100px;">Status</th>
                                                <th style="width: 100px;">Order</th>
                                                <th style="width: 120px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sortable-partners">
                                            @foreach($partners as $index => $partner)
                                                <tr data-id="{{ $partner->id }}">
                                                    <td>
                                                        <span class="drag-handle" style="cursor: grab;">
                                                            <i class="isax isax-menu"></i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" 
                                                             style="max-height: 40px; max-width: 100px; object-fit: contain;">
                                                    </td>
                                                    <td>{{ $partner->name }}</td>
                                                    <td>
                                                        @if($partner->website_url)
                                                            <a href="{{ $partner->website_url }}" target="_blank" class="text-primary">
                                                                <i class="isax isax-export-1"></i> Visit
                                                            </a>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input toggle-status" type="checkbox" 
                                                                   data-id="{{ $partner->id }}" 
                                                                   {{ $partner->is_active ? 'checked' : '' }}>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark">{{ $partner->sort_order }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('admin.partners.edit', $partner) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="isax isax-edit-2"></i>
                                                            </a>
                                                            <form action="{{ route('admin.partners.destroy', $partner) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirm('Are you sure you want to delete this partner?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                    <i class="isax isax-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="isax isax-airplane fs-1 text-muted mb-3 d-block"></i>
                                    <h5>No Partners Yet</h5>
                                    <p class="text-muted mb-3">Add airline partners to display in the homepage carousel.</p>
                                    <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
                                        <i class="isax isax-add-circle me-1"></i> Add First Partner
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle status
    document.querySelectorAll('.toggle-status').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const partnerId = this.dataset.id;
            fetch(`{{ url('admin/partners') }}/${partnerId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    this.checked = !this.checked;
                }
            })
            .catch(() => {
                this.checked = !this.checked;
            });
        });
    });

    // Sortable
    const sortable = document.getElementById('sortable-partners');
    if (sortable) {
        new Sortable(sortable, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function(evt) {
                const partners = [];
                sortable.querySelectorAll('tr').forEach((row, index) => {
                    partners.push({
                        id: row.dataset.id,
                        sort_order: index
                    });
                });

                fetch('{{ route("admin.partners.update-order") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ partners: partners })
                });
            }
        });
    }
});
</script>
@endpush
