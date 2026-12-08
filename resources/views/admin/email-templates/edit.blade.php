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

                <!-- Edit Template -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('admin.email-templates.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                                    <i class="feather-arrow-left"></i> Back
                                </a>
                                <span class="fw-bold">{{ $template->label }}</span>
                            </div>
                            <div>
                                <a href="{{ route('admin.email-templates.preview', $template->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="feather-eye"></i> Preview
                                </a>
                            </div>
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

                            <form method="POST" action="{{ route('admin.email-templates.update', $template->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label">Template Name</label>
                                    <input type="text" class="form-control" value="{{ $template->name }}" disabled>
                                    <small class="text-muted">Internal identifier - cannot be changed</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <input type="text" name="description" class="form-control" value="{{ $template->description }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Subject Line <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control" value="{{ $template->subject }}" required>
                                    <small class="text-muted">You can use placeholders like <code>@{{customer_name}}</code> in the subject</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email Body (HTML) <span class="text-danger">*</span></label>
                                    <textarea name="body" id="template-body" class="form-control font-monospace" rows="20" required>{{ $template->body }}</textarea>
                                    <small class="text-muted">Full HTML email template with CSS styles</small>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $template->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Template Active</label>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="feather-save"></i> Save Changes
                                    </button>
                                    <a href="{{ route('admin.email-templates.reset', $template->id) }}" class="btn btn-outline-warning" onclick="return confirm('Are you sure you want to reset this template to its default? Your customizations will be lost.')">
                                        <i class="feather-refresh-cw"></i> Reset to Default
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Available Placeholders -->
                    <div class="card settings mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Available Placeholders</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">Click on a placeholder to copy it to clipboard</p>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Placeholder</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($template->available_placeholders)
                                            @foreach($template->available_placeholders as $key => $description)
                                                @php $placeholder = '{{' . $key . '}}'; @endphp
                                                <tr>
                                                    <td>
                                                        <code class="placeholder-copy" style="cursor: pointer;" data-placeholder="{{ $placeholder }}" title="Click to copy">{{ $placeholder }}</code>
                                                    </td>
                                                    <td class="text-muted small">{{ $description }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="2" class="text-muted">No placeholders defined for this template</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Send Test Email -->
                    <div class="card settings mb-0">
                        <div class="card-header">
                            <h6 class="mb-0">Send Test Email</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.email-templates.send-test', $template->id) }}">
                                @csrf
                                <div class="row align-items-end">
                                    <div class="col-md-8 mb-3 mb-md-0">
                                        <label class="form-label">Test Email Address</label>
                                        <input type="email" name="test_email" class="form-control" placeholder="test@example.com" required>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-outline-primary w-100">
                                            <i class="feather-send"></i> Send Test
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted">Sends this template with sample data to the specified email</small>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /Edit Template -->

            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@push('scripts')
<script>
    // Copy placeholder to clipboard
    document.querySelectorAll('.placeholder-copy').forEach(function(el) {
        el.addEventListener('click', function() {
            const placeholder = this.getAttribute('data-placeholder');
            navigator.clipboard.writeText(placeholder).then(function() {
                // Show brief feedback
                const original = el.textContent;
                el.textContent = 'Copied!';
                el.classList.add('text-success');
                setTimeout(function() {
                    el.textContent = original;
                    el.classList.remove('text-success');
                }, 1000);
            });
        });
    });
</script>
@endpush
