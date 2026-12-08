<?php $page="register";?>
@extends('layout.mainlayout')
@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Main Wrapper -->
    <div class="main-wrapper authentication-wrapper">
        <div class="container-fuild">

            <!-- Register -->
            <div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
                <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap ">
                    <div class="col-xxl-4 col-lg-6 col-md-6 col-11 mx-auto">
                        <div class="card authentication-card">
                            <div class="card-header py-3">
                                <div class="text-center">
                                    <div class="mb-2">
                                        <x-application-logo data-logo-type="dark" class="img-fluid" style="max-height: 40px; max-width: 180px;" />
                                    </div>
                                    <h5 class="mb-0">Sign Up</h5>
                                    <p class="mb-0 small">Create your Miles Montego Account</p>
                                </div>
                            </div>
                            <div class="card-body py-3">
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Name</label>
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
												<i class="isax isax-user"></i>
											</span>
                                            <input type="text" class="form-control" name="name" placeholder="Enter Full Name" required>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Email</label>
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
												<i class="isax isax-message"></i>
											</span>
                                            <input type="email" class="form-control" name="email" placeholder="Enter Email" required>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Password</label>
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
												<i class="isax isax-lock"></i>
											</span>
                                            <input type="password" class="form-control pass-input" name="password" placeholder="Enter Password" required>
                                            <span class="input-icon-addon toggle-password">
												<i class="isax isax-eye-slash"></i>
											</span>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Confirm Password</label>
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
												<i class="isax isax-lock"></i>
											</span>
                                            <input type="password" class="form-control pass-input" name="password_confirmation" placeholder="Confirm Password" required>
                                            <span class="input-icon-addon toggle-password">
												<i class="isax isax-eye-slash"></i>
											</span>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <div class="form-check d-flex align-items-center">
                                            <input class="form-check-input mt-0" type="checkbox" value="" id="agree">
                                                <label class="form-check-label ms-2 text-gray-9 fs-14" for="agree">
                                                    I agree with the <a href="{{url('terms-conditions')}}" class="link-primary fw-medium">Terms Of Service.</a>
                                                </label>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center w-100">Register<i class="isax isax-arrow-right-3 ms-2"></i></button>
                                    </div>
                                    @php
                                        $enabledProviders = \App\Models\SocialLoginSetting::getEnabledProviders();
                                    @endphp
                                    @if(count($enabledProviders) > 0)
                                    <div class="login-or mb-2">
                                        <span class="span-or">Or</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        @if(in_array('google', $enabledProviders))
                                        <a href="{{ route('social.redirect', 'google') }}" class="btn btn-sm btn-light flex-fill d-flex align-items-center justify-content-center {{ in_array('facebook', $enabledProviders) ? 'me-2' : '' }}">
                                            <img src="{{URL::asset('build/img/icons/google-icon.svg')}}" class="me-1" alt="Google" style="height:16px">Google
                                        </a>
                                        @endif
                                        @if(in_array('facebook', $enabledProviders))
                                        <a href="{{ route('social.redirect', 'facebook') }}" class="btn btn-sm btn-light flex-fill d-flex align-items-center justify-content-center">
                                            <img src="{{URL::asset('build/img/icons/fb-icon.svg')}}" class="me-1" alt="Facebook" style="height:16px">Facebook
                                        </a>
                                        @endif
                                    </div>
                                    @endif
                                    <div class="d-flex justify-content-center">
                                        <p class="fs-14 mb-0">Already have an account? <a href="{{url('login')}}" class="link-primary fw-medium">Sign In</a></p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- /Register -->

        </div>
        <div class="coprright-footer">
            <p class="fs-14">Copyright &copy; 2025. All Rights Reserved, <a href="#" class="text-primary fw-medium">Miles Montego</a></p>
        </div>
    </div>
    <!-- /Main Wrapper -->
    
    <!-- ========================
        End Page Content
    ========================= -->

@endsection
