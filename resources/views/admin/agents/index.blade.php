<?php $page="admin-agents";?>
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="mb-0">Agents</h4>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.agent-permissions.index') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-key"></i> Manage Permissions
                                    </a>
                                    <a href="{{ route('admin.agents.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Add Agent
                                    </a>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Company</th>
                                                    <th>Bookings</th>
                                                    <th>Created</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($agents as $agent)
                                                <tr>
                                                    <td>{{ $agent->id }}</td>
                                                    <td>{{ $agent->name }}</td>
                                                    <td>{{ $agent->email }}</td>
                                                    <td>{{ $agent->phone ?? '-' }}</td>
                                                    <td>{{ $agent->company ?? '-' }}</td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $agent->bookings->count() }} bookings</span>
                                                    </td>
                                                    <td>{{ $agent->created_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                Actions
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item" href="{{ route('admin.agents.show', $agent) }}"><i class="fas fa-eye"></i> View</a></li>
                                                                <li><a class="dropdown-item" href="{{ route('admin.agents.edit', $agent) }}"><i class="fas fa-edit"></i> Edit</a></li>
                                                                <li>
                                                                    <form action="{{ route('admin.agents.destroy', $agent) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this agent?')">
                                                                            <i class="fas fa-trash"></i> Delete
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    @if($agents->hasPages())
                                    <div class="d-flex justify-content-center mt-3">
                                        {{ $agents->links() }}
                                    </div>
                                    @endif
                                </div>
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
