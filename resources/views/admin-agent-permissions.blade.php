<?php $page="admin-agent-permissions";?>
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="mb-0">Agent Permissions</h4>
                                <a href="{{ route('admin.agents.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Agents
                                </a>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Manage Agent Service Permissions</h5>
                                    <p class="card-text">Control which services each agent can manage. Only enabled permissions will show "Add" options on their dashboard.</p>
                                </div>
                                <div class="card-body">
                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Agent Name</th>
                                                    <th>Email</th>
                                                    <th>Company</th>
                                                    <th>Hotels</th>
                                                    <th>Cars</th>
                                                    <th>Flights</th>
                                                    <th>Tours</th>
                                                    <th>Cruises</th>
                                                    <th>Buses</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($agents as $agent)
                                                <tr>
                                                    <td>{{ $agent->user->name }}</td>
                                                    <td>{{ $agent->user->email }}</td>
                                                    <td>{{ $agent->company ?? 'N/A' }}</td>
                                                    <form action="{{ route('admin.agent-permissions.update', $agent) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                                       name="can_manage_hotels" value="1"
                                                                       {{ $agent->can_manage_hotels ? 'checked' : '' }}
                                                                       onchange="this.form.submit()">
                                                                <label class="form-check-label"></label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                                       name="can_manage_cars" value="1"
                                                                       {{ $agent->can_manage_cars ? 'checked' : '' }}
                                                                       onchange="this.form.submit()">
                                                                <label class="form-check-label"></label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                                       name="can_manage_flights" value="1"
                                                                       {{ $agent->can_manage_flights ? 'checked' : '' }}
                                                                       onchange="this.form.submit()">
                                                                <label class="form-check-label"></label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                                       name="can_manage_tours" value="1"
                                                                       {{ $agent->can_manage_tours ? 'checked' : '' }}
                                                                       onchange="this.form.submit()">
                                                                <label class="form-check-label"></label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                                       name="can_manage_cruises" value="1"
                                                                       {{ $agent->can_manage_cruises ? 'checked' : '' }}
                                                                       onchange="this.form.submit()">
                                                                <label class="form-check-label"></label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                                       name="can_manage_buses" value="1"
                                                                       {{ $agent->can_manage_buses ? 'checked' : '' }}
                                                                       onchange="this.form.submit()">
                                                                <label class="form-check-label"></label>
                                                            </div>
                                                        </td>
                                                    </form>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                                onclick="editAgentPermissions({{ $agent->id }})">
                                                            <i class="fas fa-edit"></i> Edit All
                                                        </button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Bulk Actions -->
                                    <div class="mt-4">
                                        <h6>Bulk Actions</h6>
                                        <form action="{{ route('admin.agent-permissions.bulk-update') }}" method="POST" id="bulkForm">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="mb-3">
                                                        <label class="form-label">Select Agents</label>
                                                        <div class="row">
                                                            @foreach($agents as $agent)
                                                            <div class="col-md-4">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                           name="agent_ids[]" value="{{ $agent->id }}"
                                                                           id="agent_{{ $agent->id }}">
                                                                    <label class="form-check-label" for="agent_{{ $agent->id }}">
                                                                        {{ $agent->user->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">Set Permissions</label>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="can_manage_hotels" value="1">
                                                            <label class="form-check-label">Hotels</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="can_manage_cars" value="1">
                                                            <label class="form-check-label">Cars</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="can_manage_flights" value="1">
                                                            <label class="form-check-label">Flights</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="can_manage_tours" value="1">
                                                            <label class="form-check-label">Tours</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="can_manage_cruises" value="1">
                                                            <label class="form-check-label">Cruises</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="can_manage_buses" value="1">
                                                            <label class="form-check-label">Buses</label>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Apply to Selected Agents</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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

    <script>
        function editAgentPermissions(agentId) {
            // You can implement a modal here for editing all permissions at once
            console.log('Edit permissions for agent:', agentId);
        }
    </script>
@endsection
