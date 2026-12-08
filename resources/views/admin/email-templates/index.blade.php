<?php $page="admin-email-templates";?>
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

                <!-- Email Templates -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-0">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6>Email Templates</h6>
                            <span class="badge bg-primary">{{ $templates->count() }} Templates</span>
                        </div>
                        <div class="card-body pb-3">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <p class="text-muted mb-4">Customize the email templates sent to users. Use placeholders like <code>@{{ customer_name }}</code> to insert dynamic content.</p>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Template</th>
                                            <th>Subject</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($templates as $template)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong>{{ $template->label }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $template->description }}</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <code class="text-dark small">{{ Str::limit($template->subject, 40) }}</code>
                                                </td>
                                                <td>
                                                    @if($template->is_active)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.email-templates.preview', $template->id) }}" class="btn btn-sm btn-outline-info" title="Preview">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.email-templates.edit', $template->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4">
                                                    <p class="text-muted mb-0">No email templates found.</p>
                                                    <p class="small text-muted">Run <code>php artisan db:seed --class=EmailTemplateSeeder</code> to create default templates.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Email Templates -->

            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection
