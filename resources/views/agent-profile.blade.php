<?php $page="agent-profile";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'profile'])
                <!-- /Sidebar -->

                <!-- Profile Settings -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-0">
                        <div class="card-header">
                            <h6>Settings</h6>
                        </div>
                        <div class="card-body pb-3">
                            <div class="settings-link d-flex align-items-center flex-wrap">
                                <a href="{{route('agent.settings')}}" class="active ps-3"><i class="isax isax-user-octagon me-2"></i>Edit Profile</a>
                                <a href="{{route('agent.account-settings')}}"><i class="isax isax-wallet-money me-2"></i>Account Settings</a>
                                <a href="{{route('agent.security-settings')}}"><i class="isax isax-shield-tick me-2"></i>Security</a>
                                <a href="{{route('agent.plans-settings')}}"><i class="isax isax-star me-2"></i>Plans & Billing</a>
                            </div>

                            <!-- Settings Content -->
                             <form method="POST" action="{{ route('agent.profile.update') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="settings-content mb-3">
                                    <h6 class="fs-16 mb-3">Basic Information</h6>
                                    <div class="row gy-2">
                                        <div class="col-lg-12">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $agent && $agent->avatar ? asset($agent->avatar) : URL::asset('build/img/users/user-lg-26.jpg') }}" alt="image" class="img-fluid avatar avatar-xxl br-10 flex-shrink-0 me-3">
                                                <div>
                                                    <p class="fs-14 text-gray-6 fw-normal mb-2">Recommended dimensions are typically 400 x 400 pixels.</p>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-2">
                                                            <label class="upload-btn" for="fileUpload">Upload</label>
                                                            <input type="file" id="fileUpload" name="avatar" style="display: none;">
                                                        </div>
                                                        <a href="#" class="btn btn-light btn-md">Remove</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">First Name</label>
                                                <input type="text" class="form-control" name="first_name" value="{{ old('first_name', $agent ? $agent->first_name : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Last Name</label>
                                                <input type="text" class="form-control" name="last_name" value="{{ old('last_name', $agent ? $agent->last_name : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" value="{{ old('email', $agent ? $agent->email : auth()->user()->email) }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Phone</label>
                                                <input type="text" class="form-control" name="phone" value="{{ old('phone', $agent ? $agent->phone : '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="settings-content">
                                    <h6 class="fs-16 mb-3">Address Information</h6>
                                    <div class="row gy-2">
                                        <div class="col-lg-12">
                                            <div>
                                                <label class="form-label">Address</label>
                                                <input type="text" class="form-control" name="address" value="{{ old('address', $agent ? $agent->address : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Country</label>
                                                <select class="select" name="country">
                                                    <option>Select</option>
                                                    <option value="United States" {{ old('country', $agent ? $agent->country : '') == 'United States' ? 'selected' : '' }}>United States</option>
                                                    <option value="Canada" {{ old('country', $agent ? $agent->country : '') == 'Canada' ? 'selected' : '' }}>Canada</option>
                                                    <option value="United Kingdom" {{ old('country', $agent ? $agent->country : '') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">State</label>
                                                <select class="select" name="state">
                                                    <option>Select</option>
                                                    <option value="California" {{ old('state', $agent ? $agent->state : '') == 'California' ? 'selected' : '' }}>California</option>
                                                    <option value="Texas" {{ old('state', $agent ? $agent->state : '') == 'Texas' ? 'selected' : '' }}>Texas</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">City</label>
                                                <select class="select" name="city">
                                                    <option>Select</option>
                                                    <option value="New York" {{ old('city', $agent ? $agent->city : '') == 'New York' ? 'selected' : '' }}>New York</option>
                                                    <option value="Tokyo" {{ old('city', $agent ? $agent->city : '') == 'Tokyo' ? 'selected' : '' }}>Tokyo</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Postal Code</label>
                                                <input type="text" class="form-control" name="postal_code" value="{{ old('postal_code', $agent ? $agent->postal_code : '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end mt-3">
                                    <a href="#" class="btn btn-light me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                            <!-- /Settings Content-->

                        </div>
                    </div>
                </div>
                <!-- /Profile Settings -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection
