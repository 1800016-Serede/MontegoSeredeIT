<?php
$page="admin-esim-destinations";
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

                <!-- Main Content -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-1">eSIM Destinations</h5>
                                <p class="card-text mb-0 text-muted">Manage eSIM destinations displayed on the eSIM page</p>
                            </div>
                            <a href="{{ route('admin.esim-destinations.create') }}" class="btn btn-primary btn-sm">
                                <i class="isax isax-add me-1"></i>Add Destination
                            </a>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- Filter Tabs -->
                            <ul class="nav nav-pills mb-3" id="destTypeTabs">
                                <li class="nav-item">
                                    <a class="nav-link active" data-filter="all" href="#">All</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-filter="country" href="#">Countries</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-filter="region" href="#">Regions</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-filter="global" href="#">Global</a>
                                </li>
                            </ul>

                            @if($destinations->isEmpty())
                                <div class="text-center py-5">
                                    <i class="isax isax-global fs-1 text-muted mb-3 d-block"></i>
                                    <h5>No eSIM Destinations Yet</h5>
                                    <p class="text-muted">Add your first eSIM destination to display on the eSIM page.</p>
                                    <a href="{{ route('admin.esim-destinations.create') }}" class="btn btn-primary">
                                        <i class="isax isax-add me-1"></i>Add Destination
                                    </a>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle" id="destinationsTable">
                                        <thead>
                                            <tr>
                                                <th width="50">Flag</th>
                                                <th>Name</th>
                                                <th>Type</th>
                                                <th>Price/Day</th>
                                                <th width="80">Order</th>
                                                <th width="100">Status</th>
                                                <th width="120">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($destinations as $destination)
                                                <tr data-type="{{ $destination->type }}">
                                                    <td>
                                                        @if($destination->type === 'country' && $destination->country_code)
                                                            <img src="https://flagcdn.com/w40/{{ strtolower($destination->country_code) }}.png" 
                                                                 alt="{{ $destination->name }}" class="rounded" width="32">
                                                        @elseif($destination->type === 'region')
                                                            <span class="fs-4">🌍</span>
                                                        @else
                                                            <span class="fs-4">🌐</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $destination->name }}</strong>
                                                        @if($destination->is_popular)
                                                            <span class="badge bg-primary ms-1">Popular</span>
                                                        @endif
                                                        @if($destination->is_best_value)
                                                            <span class="badge bg-success ms-1">Best Value</span>
                                                        @endif
                                                        @if($destination->coverage_info)
                                                            <br><small class="text-muted">{{ $destination->coverage_info }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $destination->type === 'country' ? 'info' : ($destination->type === 'region' ? 'warning' : 'primary') }}-light 
                                                                     text-{{ $destination->type === 'country' ? 'info' : ($destination->type === 'region' ? 'warning' : 'primary') }}">
                                                            {{ ucfirst($destination->type) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong class="text-primary">{{ $destination->currency }} {{ number_format($destination->price_per_day, 2) }}</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark">{{ $destination->display_order }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input status-toggle" type="checkbox" 
                                                                   data-id="{{ $destination->id }}"
                                                                   {{ $destination->is_active ? 'checked' : '' }}>
                                                        </div>
                                                        @if($destination->is_active)
                                                            <span class="badge bg-success-light text-success">Active</span>
                                                        @else
                                                            <span class="badge bg-secondary-light text-secondary">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-1">
                                                            <a href="{{ route('admin.esim-destinations.edit', $destination) }}" 
                                                               class="btn btn-sm btn-outline-primary" title="Edit">
                                                                <i class="isax isax-edit-2"></i>
                                                            </a>
                                                            <form action="{{ route('admin.esim-destinations.destroy', $destination) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirm('Are you sure you want to delete this destination?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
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
                            @endif
                        </div>
                    </div>

                    <!-- Quick Add Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="isax isax-flash me-2"></i>Quick Add Popular Destinations</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3">Click to quickly add popular eSIM destinations:</p>
                            <form action="{{ route('admin.esim-destinations.quick-add') }}" method="POST">
                                @csrf
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="submit" name="preset" value="popular_countries" class="btn btn-outline-primary btn-sm">
                                        <i class="isax isax-flag me-1"></i>Popular Countries
                                    </button>
                                    <button type="submit" name="preset" value="regions" class="btn btn-outline-warning btn-sm">
                                        <i class="isax isax-global me-1"></i>All Regions
                                    </button>
                                    <button type="submit" name="preset" value="global" class="btn btn-outline-success btn-sm">
                                        <i class="isax isax-global-search me-1"></i>Global Plan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="isax isax-info-circle me-2"></i>About eSIM Destinations</h6>
                        </div>
                        <div class="card-body">
                            <ul class="mb-0 ps-3">
                                <li><strong>Countries:</strong> Individual country eSIM plans (use ISO 2-letter country codes)</li>
                                <li><strong>Regions:</strong> Multi-country regional plans (Europe, Asia, etc.)</li>
                                <li><strong>Global:</strong> Worldwide coverage plans</li>
                                <li>Use <strong>Display Order</strong> to control the position of destinations</li>
                                <li>Mark popular destinations with <strong>Popular</strong> or <strong>Best Value</strong> badges</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- /Main Content -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@section('script')
<script>
// Status toggle
document.querySelectorAll('.status-toggle').forEach(function(toggle) {
    toggle.addEventListener('change', function() {
        const destId = this.dataset.id;
        const row = this.closest('tr');
        const badge = row.querySelector('.badge.bg-success-light, .badge.bg-secondary-light');
        
        fetch(`{{ url('admin/esim-destinations') }}/${destId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.is_active) {
                    badge.className = 'badge bg-success-light text-success';
                    badge.textContent = 'Active';
                } else {
                    badge.className = 'badge bg-secondary-light text-secondary';
                    badge.textContent = 'Inactive';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.checked = !this.checked;
        });
    });
});

// Filter tabs
document.querySelectorAll('#destTypeTabs .nav-link').forEach(function(tab) {
    tab.addEventListener('click', function(e) {
        e.preventDefault();
        const filter = this.dataset.filter;
        
        document.querySelectorAll('#destTypeTabs .nav-link').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        document.querySelectorAll('#destinationsTable tbody tr').forEach(function(row) {
            if (filter === 'all' || row.dataset.type === filter) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>
@endsection
