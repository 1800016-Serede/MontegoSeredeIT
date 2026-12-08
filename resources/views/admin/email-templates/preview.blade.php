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

                <!-- Preview Template -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('admin.email-templates.edit', $template->id) }}" class="btn btn-sm btn-outline-secondary me-2">
                                    <i class="feather-arrow-left"></i> Back to Edit
                                </a>
                                <span class="fw-bold">Preview: {{ $template->label }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Subject Preview -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Subject:</label>
                                <div class="p-3 bg-light rounded border">
                                    {{ $subject }}
                                </div>
                            </div>

                            <!-- Email Preview -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Body:</label>
                                <div class="border rounded" style="background: #fff;">
                                    <div class="p-2 bg-light border-bottom d-flex align-items-center">
                                        <span class="badge bg-secondary me-2">Preview Mode</span>
                                        <small class="text-muted">This is how the email will appear to recipients (using sample data)</small>
                                    </div>
                                    <iframe id="email-preview" srcdoc="{{ htmlspecialchars($body) }}" style="width: 100%; min-height: 600px; border: none;"></iframe>
                                </div>
                            </div>

                            <!-- Sample Data Used -->
                            <div class="mt-4">
                                <div class="accordion" id="sampleDataAccordion">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="sampleDataHeading">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sampleDataCollapse" aria-expanded="false" aria-controls="sampleDataCollapse">
                                                <i class="feather-code me-2"></i> Sample Data Used for Preview
                                            </button>
                                        </h2>
                                        <div id="sampleDataCollapse" class="accordion-collapse collapse" aria-labelledby="sampleDataHeading" data-bs-parent="#sampleDataAccordion">
                                            <div class="accordion-body">
                                                <table class="table table-sm table-bordered mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 30%">Placeholder</th>
                                                            <th>Sample Value</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($sampleData as $key => $value)
                                                            <tr>
                                                                @php $placeholder = '{{' . $key . '}}'; @endphp
                                                                <td><code>{{ $placeholder }}</code></td>
                                                                <td class="small text-break">{{ is_string($value) ? Str::limit($value, 100) : json_encode($value) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.email-templates.edit', $template->id) }}" class="btn btn-primary">
                                    <i class="feather-edit"></i> Edit Template
                                </a>
                                <a href="{{ route('admin.email-templates.index') }}" class="btn btn-outline-secondary">
                                    <i class="feather-list"></i> All Templates
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Preview Template -->

            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@push('scripts')
<script>
    // Auto-resize iframe to fit content
    document.getElementById('email-preview').addEventListener('load', function() {
        try {
            this.style.height = this.contentWindow.document.body.scrollHeight + 'px';
        } catch(e) {
            // Cross-origin issues, keep default height
        }
    });
</script>
@endpush
