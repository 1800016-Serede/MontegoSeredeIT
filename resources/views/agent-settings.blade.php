<?php $page="agent-settings";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'settings'])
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
                             <form action="{{ route('agent.profile.update') }}" method="POST" enctype="multipart/form-data">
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
                                                <input type="text" class="form-control" name="first_name" value="{{ $agent->first_name ?? auth()->user()->name }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Last Name</label>
                                                <input type="text" class="form-control" name="last_name" value="{{ $agent->last_name ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" value="{{ $agent->email ?? auth()->user()->email }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Phone</label>
                                                <input type="text" class="form-control" name="phone" value="{{ $agent->phone ?? '' }}">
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
                                                <input type="text" class="form-control" name="address" value="{{ $agent->address ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Country</label>
                                                <input type="text" class="form-control" name="country" value="{{ $agent->country ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">State</label>
                                                <input type="text" class="form-control" name="state" value="{{ $agent->state ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">City</label>
                                                <input type="text" class="form-control" name="city" value="{{ $agent->city ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <label class="form-label">Postal Code</label>
                                                <input type="text" class="form-control" name="postal_code" value="{{ $agent->postal_code ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endif
                                @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endif
                                <div class="d-flex align-items-center justify-content-end mt-3">
                                    <a href="{{ route('agent.dashboard') }}" class="btn btn-light me-2">Cancel</a>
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