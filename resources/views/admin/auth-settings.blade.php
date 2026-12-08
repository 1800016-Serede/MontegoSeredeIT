<?php $page="admin-auth-settings";?>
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

                <!-- Auth Settings -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-0">
                        <div class="card-header">
                            <h6>Authentication Settings</h6>
                            <p class="text-muted mb-0">Configure social login options for users</p>
                        </div>
                        <div class="card-body">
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

                            <form method="POST" action="{{ route('admin.auth-settings.update') }}">
                                @csrf

                                <!-- Google Login Settings -->
                                <div class="card shadow-none bg-gray-transparent mb-4">
                                    <div class="card-header border-bottom">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ URL::asset('build/img/icons/google-icon.svg') }}" alt="Google" class="me-2" style="width: 24px; height: 24px;">
                                                <h6 class="mb-0">Google Login</h6>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="google_enabled" id="google_enabled" 
                                                    {{ isset($socialLoginSettings['google']) && $socialLoginSettings['google']->is_enabled ? 'checked' : '' }}>
                                                <label class="form-check-label" for="google_enabled">Enable</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted small mb-3">
                                            Allow users to sign in with their Google account. 
                                            <a href="https://console.developers.google.com/apis/credentials" target="_blank" class="link-primary">
                                                Get credentials from Google Cloud Console
                                            </a>
                                        </p>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Client ID</label>
                                                <input type="text" class="form-control" name="google_client_id" 
                                                    value="{{ isset($socialLoginSettings['google']) ? $socialLoginSettings['google']->client_id : '' }}"
                                                    placeholder="Enter Google Client ID">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Client Secret</label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control secret-input" name="google_client_secret" 
                                                        value="{{ isset($socialLoginSettings['google']) ? $socialLoginSettings['google']->client_secret : '' }}"
                                                        placeholder="Enter Google Client Secret">
                                                    <button class="btn btn-outline-secondary toggle-secret" type="button">
                                                        <i class="isax isax-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Callback URL</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" value="{{ url('/auth/google/callback') }}" readonly>
                                                    <button class="btn btn-outline-secondary copy-btn" type="button" data-copy="{{ url('/auth/google/callback') }}">
                                                        <i class="isax isax-copy"></i>
                                                    </button>
                                                </div>
                                                <small class="text-muted">Add this URL to your Google OAuth 2.0 Authorized redirect URIs</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Facebook Login Settings -->
                                <div class="card shadow-none bg-gray-transparent mb-4">
                                    <div class="card-header border-bottom">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ URL::asset('build/img/icons/fb-icon.svg') }}" alt="Facebook" class="me-2" style="width: 24px; height: 24px;">
                                                <h6 class="mb-0">Facebook Login</h6>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="facebook_enabled" id="facebook_enabled" 
                                                    {{ isset($socialLoginSettings['facebook']) && $socialLoginSettings['facebook']->is_enabled ? 'checked' : '' }}>
                                                <label class="form-check-label" for="facebook_enabled">Enable</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted small mb-3">
                                            Allow users to sign in with their Facebook account. 
                                            <a href="https://developers.facebook.com/apps/" target="_blank" class="link-primary">
                                                Get credentials from Meta for Developers
                                            </a>
                                        </p>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">App ID</label>
                                                <input type="text" class="form-control" name="facebook_client_id" 
                                                    value="{{ isset($socialLoginSettings['facebook']) ? $socialLoginSettings['facebook']->client_id : '' }}"
                                                    placeholder="Enter Facebook App ID">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">App Secret</label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control secret-input" name="facebook_client_secret" 
                                                        value="{{ isset($socialLoginSettings['facebook']) ? $socialLoginSettings['facebook']->client_secret : '' }}"
                                                        placeholder="Enter Facebook App Secret">
                                                    <button class="btn btn-outline-secondary toggle-secret" type="button">
                                                        <i class="isax isax-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Callback URL</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" value="{{ url('/auth/facebook/callback') }}" readonly>
                                                    <button class="btn btn-outline-secondary copy-btn" type="button" data-copy="{{ url('/auth/facebook/callback') }}">
                                                        <i class="isax isax-copy"></i>
                                                    </button>
                                                </div>
                                                <small class="text-muted">Add this URL to your Facebook App's Valid OAuth Redirect URIs</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Setup Instructions -->
                                <div class="card shadow-none border mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="isax isax-info-circle me-2"></i>Setup Instructions</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="accordion" id="setupAccordion">
                                            <div class="accordion-item border-0">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#googleSetup">
                                                        <img src="{{ URL::asset('build/img/icons/google-icon.svg') }}" alt="Google" class="me-2" style="width: 20px;">
                                                        Google OAuth Setup
                                                    </button>
                                                </h2>
                                                <div id="googleSetup" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                                    <div class="accordion-body">
                                                        <ol class="mb-0">
                                                            <li>Go to <a href="https://console.developers.google.com/" target="_blank">Google Cloud Console</a></li>
                                                            <li>Create a new project or select an existing one</li>
                                                            <li>Navigate to "APIs & Services" → "Credentials"</li>
                                                            <li>Click "Create Credentials" → "OAuth client ID"</li>
                                                            <li>Select "Web application" as application type</li>
                                                            <li>Add your domain to "Authorized JavaScript origins"</li>
                                                            <li>Add the callback URL shown above to "Authorized redirect URIs"</li>
                                                            <li>Copy the Client ID and Client Secret to this form</li>
                                                        </ol>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item border-0">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#facebookSetup">
                                                        <img src="{{ URL::asset('build/img/icons/fb-icon.svg') }}" alt="Facebook" class="me-2" style="width: 20px;">
                                                        Facebook OAuth Setup
                                                    </button>
                                                </h2>
                                                <div id="facebookSetup" class="accordion-collapse collapse" data-bs-parent="#setupAccordion">
                                                    <div class="accordion-body">
                                                        <ol class="mb-0">
                                                            <li>Go to <a href="https://developers.facebook.com/apps/" target="_blank">Meta for Developers</a></li>
                                                            <li>Create a new app or select an existing one</li>
                                                            <li>Add "Facebook Login" product to your app</li>
                                                            <li>Go to Facebook Login → Settings</li>
                                                            <li>Add the callback URL shown above to "Valid OAuth Redirect URIs"</li>
                                                            <li>Go to Settings → Basic to get your App ID and App Secret</li>
                                                            <li>Copy the App ID and App Secret to this form</li>
                                                            <li>Make sure your app is in "Live" mode for production use</li>
                                                        </ol>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">Save Settings</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /Auth Settings -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Toggle password visibility
    $('.toggle-secret').click(function() {
        var input = $(this).closest('.input-group').find('.secret-input');
        var icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('isax-eye').addClass('isax-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('isax-eye-slash').addClass('isax-eye');
        }
    });

    // Copy to clipboard
    $('.copy-btn').click(function() {
        var text = $(this).data('copy');
        navigator.clipboard.writeText(text).then(() => {
            var btn = $(this);
            var originalHtml = btn.html();
            btn.html('<i class="isax isax-tick-circle text-success"></i>');
            setTimeout(function() {
                btn.html(originalHtml);
            }, 2000);
        });
    });
});
</script>
@endsection
