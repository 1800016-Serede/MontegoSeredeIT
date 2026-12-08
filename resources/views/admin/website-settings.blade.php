<?php
$page="admin-website-settings";
use App\Models\Setting;
?>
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
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Slider Content Settings -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#slider-content-collapse" aria-expanded="true" aria-controls="slider-content-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Slider Content</h5>
                                    <p class="card-text mb-0">Manage the title and description text displayed in the homepage slider.</p>
                                </div>
                                <i class="isax isax-arrow-down-1 toggle-icon"></i>
                            </div>
                        </div>
                        <div id="slider-content-collapse" class="collapse show">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.slider-content.update') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">Slider Title</label>
                                                <input type="text" name="slider_title" class="form-control" value="{{ Setting::getValue('slider_title', 'Get Closer to the Dream: <span>Your Tour</span> Essentials Await') }}" placeholder="Enter slider title" required>
                                                <small class="text-muted">You can use HTML tags like <span> for styling.</small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">Slider Description</label>
                                                <textarea name="slider_description" class="form-control" rows="3" placeholder="Enter slider description">{{ Setting::getValue('slider_description', 'Your ultimate destination for all things help you celebrate & remember tour experience.') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Slider Content
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Homepage Theme Selection -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#homepage-theme-collapse" aria-expanded="false" aria-controls="homepage-theme-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Homepage Theme</h5>
                                    <p class="card-text mb-0">Select which homepage theme to display as the main homepage.</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>
                        <div id="homepage-theme-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.homepage-theme.update') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Homepage Theme</label>
                                                <select name="homepage_theme" class="form-select" required>
                                                    @foreach($availableThemes as $key => $name)
                                                        <option value="{{ $key }}" {{ $homepageTheme == $key ? 'selected' : '' }}>
                                                            {{ $name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Homepage Theme
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Montego Vacations Hero Settings -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#montego-hero-collapse" aria-expanded="false" aria-controls="montego-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Montego Vacations Hero</h5>
                                    <p class="card-text mb-0">Manage the hero banner for the Montego Vacations page including image, text, and promotional content.</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-montego-hero-form" action="{{ route('admin.website-settings.montego-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="montego-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.montego-hero.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <!-- Hero Image Upload -->
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <h6 class="fw-bold mb-3"><i class="isax isax-image me-2"></i>Hero Banner Image</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Hero Background Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x600 pixels. Leave empty to use gradient background.</p>
                                                    @if(Setting::getValue('montego_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('montego_hero_image')) }}" alt="Montego Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="montego_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-montego-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No image uploaded (using gradient)
                                                            </div>
                                                        </div>
                                                        <input type="file" name="montego_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <div class="form-check mb-3">
                                                        <input class="form-check-input" type="checkbox" name="montego_hero_use_image" value="1" id="montego_hero_use_image" {{ Setting::getValue('montego_hero_use_image') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="montego_hero_use_image">
                                                            Use uploaded image as background
                                                        </label>
                                                    </div>
                                                    <p class="text-muted small mb-0">When checked, the uploaded image will be used as the hero background instead of the default gradient.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Badge and Main Price Section -->
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <h6 class="fw-bold mb-3"><i class="isax isax-tag me-2"></i>Badge & Main Offer</h6>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Badge Text</label>
                                                <input type="text" name="montego_hero_badge_text" class="form-control" value="{{ Setting::getValue('montego_hero_badge_text', 'SITEWIDE DEAL!') }}" placeholder="SITEWIDE DEAL!">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Price Label</label>
                                                <input type="text" name="montego_hero_price_label" class="form-control" value="{{ Setting::getValue('montego_hero_price_label', 'Up to') }}" placeholder="Up to">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Price Amount</label>
                                                <input type="text" name="montego_hero_price_amount" class="form-control" value="{{ Setting::getValue('montego_hero_price_amount', '$1,200') }}" placeholder="$1,200">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Montego Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Flight Grid Hero Image -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#flight-grid-hero-collapse" aria-expanded="false" aria-controls="flight-grid-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Flight Grid Hero Image</h5>
                                    <p class="card-text mb-0">Upload a hero banner image for the flight grid page (1920x450px recommended).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-flight-grid-hero-form" action="{{ route('admin.website-settings.flight-grid-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="flight-grid-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.flight-grid-hero-image.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Flight Grid Hero Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x450 pixels</p>
                                                    @if(Setting::getValue('flight_grid_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('flight_grid_hero_image')) }}" alt="Flight Grid Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="flight_grid_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-flight-grid-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No hero image uploaded
                                                            </div>
                                                        </div>
                                                        <input type="file" name="flight_grid_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <p class="text-muted small">
                                                        <i class="isax isax-info-circle me-1"></i>
                                                        This hero image will be displayed at the top of the Flight Grid page.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Flight Grid Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Flight List Hero Image -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#flight-list-hero-collapse" aria-expanded="false" aria-controls="flight-list-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Flight List Hero Image</h5>
                                    <p class="card-text mb-0">Upload a hero banner image for the flight list page (1920x450px recommended).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-flight-list-hero-form" action="{{ route('admin.website-settings.flight-list-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="flight-list-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.flight-list-hero-image.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Flight List Hero Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x450 pixels</p>
                                                    @if(Setting::getValue('flight_list_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('flight_list_hero_image')) }}" alt="Flight List Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="flight_list_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-flight-list-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No hero image uploaded
                                                            </div>
                                                        </div>
                                                        <input type="file" name="flight_list_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <p class="text-muted small">
                                                        <i class="isax isax-info-circle me-1"></i>
                                                        This hero image will be displayed at the top of the Flight List page.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Flight List Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Hotels Hero Image -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#hotels-hero-collapse" aria-expanded="false" aria-controls="hotels-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Hotels Hero Image</h5>
                                    <p class="card-text mb-0">Upload a hero banner image for the hotels page (1920x450px recommended).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-hotels-hero-form" action="{{ route('admin.website-settings.hotels-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="hotels-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.hotels-hero-image.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Hotels Hero Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x450 pixels</p>
                                                    @if(Setting::getValue('hotels_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('hotels_hero_image')) }}" alt="Hotels Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="hotels_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-hotels-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No hero image uploaded
                                                            </div>
                                                        </div>
                                                        <input type="file" name="hotels_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <p class="text-muted small">
                                                        <i class="isax isax-info-circle me-1"></i>
                                                        This hero image will be displayed at the top of the Hotels page.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Hotels Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Car Grid Hero Image -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#car-grid-hero-collapse" aria-expanded="false" aria-controls="car-grid-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Car Grid Hero Image</h5>
                                    <p class="card-text mb-0">Upload a hero banner image for the car grid page (1920x450px recommended).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-car-grid-hero-form" action="{{ route('admin.website-settings.car-grid-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="car-grid-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.car-grid-hero-image.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Car Grid Hero Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x450 pixels</p>
                                                    @if(Setting::getValue('car_grid_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('car_grid_hero_image')) }}" alt="Car Grid Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="car_grid_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-car-grid-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No hero image uploaded
                                                            </div>
                                                        </div>
                                                        <input type="file" name="car_grid_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <p class="text-muted small">
                                                        <i class="isax isax-info-circle me-1"></i>
                                                        This hero image will be displayed at the top of the Car Grid page.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Car Grid Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Car List Hero Image -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#car-list-hero-collapse" aria-expanded="false" aria-controls="car-list-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Car List Hero Image</h5>
                                    <p class="card-text mb-0">Upload a hero banner image for the car list page (1920x450px recommended).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-car-list-hero-form" action="{{ route('admin.website-settings.car-list-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="car-list-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.car-list-hero-image.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Car List Hero Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x450 pixels</p>
                                                    @if(Setting::getValue('car_list_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('car_list_hero_image')) }}" alt="Car List Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="car_list_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-car-list-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No hero image uploaded
                                                            </div>
                                                        </div>
                                                        <input type="file" name="car_list_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <p class="text-muted small">
                                                        <i class="isax isax-info-circle me-1"></i>
                                                        This hero image will be displayed at the top of the Car List page.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Car List Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Tour Grid Hero Image -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#tour-grid-hero-collapse" aria-expanded="false" aria-controls="tour-grid-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Tour Grid Hero Image</h5>
                                    <p class="card-text mb-0">Upload a hero banner image for the tour grid page (1920x450px recommended).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-tour-grid-hero-form" action="{{ route('admin.website-settings.tour-grid-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="tour-grid-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.tour-grid-hero-image.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Tour Grid Hero Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x450 pixels</p>
                                                    @if(Setting::getValue('tour_grid_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('tour_grid_hero_image')) }}" alt="Tour Grid Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="tour_grid_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-tour-grid-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No hero image uploaded
                                                            </div>
                                                        </div>
                                                        <input type="file" name="tour_grid_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <p class="text-muted small">
                                                        <i class="isax isax-info-circle me-1"></i>
                                                        This hero image will be displayed at the top of the Tour Grid page.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Tour Grid Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Tour List Hero Image -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#tour-list-hero-collapse" aria-expanded="false" aria-controls="tour-list-hero-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Tour List Hero Image</h5>
                                    <p class="card-text mb-0">Upload a hero banner image for the tour list page (1920x450px recommended).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-tour-list-hero-form" action="{{ route('admin.website-settings.tour-list-hero-image.delete') }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div id="tour-list-hero-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.tour-list-hero-image.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title">Tour List Hero Image</h6>
                                                    <p class="text-muted small">Recommended: 1920x450 pixels</p>
                                                    @if(Setting::getValue('tour_list_hero_image'))
                                                        <div class="mb-3">
                                                            <img src="{{ asset('storage/' . Setting::getValue('tour_list_hero_image')) }}" alt="Tour List Hero" class="img-fluid rounded" style="max-height: 150px;">
                                                        </div>
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <input type="file" name="tour_list_hero_image" class="form-control form-control-sm" accept="image/*">
                                                            <button type="button" class="btn btn-danger btn-sm" data-form-id="delete-tour-list-hero-form" onclick="showDeletePrompt(this);">
                                                                <i class="isax isax-trash"></i>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="mb-3">
                                                            <div class="text-muted" style="height: 100px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 5px;">
                                                                No hero image uploaded
                                                            </div>
                                                        </div>
                                                        <input type="file" name="tour_list_hero_image" class="form-control" accept="image/*">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <p class="text-muted small">
                                                        <i class="isax isax-info-circle me-1"></i>
                                                        This hero image will be displayed at the top of the Tour List page.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Tour List Hero
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Page Sliders -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#page-sliders-collapse" aria-expanded="false" aria-controls="page-sliders-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Page Sliders</h5>
                                    <p class="card-text mb-0">Upload slider images for different pages (4 images per page, max 20MB each).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>
                        <div id="page-sliders-collapse" class="collapse">
                            <div class="card-body">
                                @foreach($pages as $key => $name)
                                    <div class="mb-4 border-bottom pb-3">
                                        <h6 class="fw-bold mb-3">{{ $name }} Sliders</h6>
                                        <form action="{{ route('admin.website-settings.sliders.update', $key) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                @for($i = 0; $i < 4; $i++)
                                                    <div class="col-md-3">
                                                        <div class="card border">
                                                            <div class="card-body text-center p-2">
                                                                <p class="small mb-1">Slider {{ $i + 1 }}</p>
                                                                @if(isset($pageSliders[$key][$i]) && $pageSliders[$key][$i])
                                                                    <div class="mb-2">
                                                                        <img src="{{ asset('storage/' . $pageSliders[$key][$i]) }}" alt="{{ $name }} Slider {{ $i + 1 }}" class="img-fluid rounded" style="max-height: 80px;">
                                                                    </div>
                                                                    <div class="d-flex gap-1">
                                                                        <input type="file" name="sliders[{{ $i }}]" class="form-control form-control-sm" accept="image/*,video/*">
                                                                        <a href="{{ route('admin.website-settings.sliders.delete', [$key, $i]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this slider?')">
                                                                            <i class="isax isax-trash"></i>
                                                                        </a>
                                                                    </div>
                                                                @else
                                                                    <input type="file" name="sliders[{{ $i }}]" class="form-control" accept="image/*,video/*">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                            </div>
                                            <div class="d-flex justify-content-end mt-2">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="isax isax-tick-circle me-1"></i>Update {{ $name }} Sliders
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Background Images -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#backgrounds-collapse" aria-expanded="false" aria-controls="backgrounds-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Background Images</h5>
                                    <p class="card-text mb-0">Upload background images for various sections.</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>
                        <div id="backgrounds-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.backgrounds.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        @php
                                        $backgroundFields = [
                                            'client_section_bg' => ['label' => 'Client Section Background', 'help' => 'Background for the client/partner logos section'],
                                            'update_section_bg' => ['label' => 'Update Section Background', 'help' => 'Background for the updates/news section'],
                                            'about_section_bg1' => ['label' => 'About Section Background 1', 'help' => 'First background image for about section'],
                                            'about_section_bg2' => ['label' => 'About Section Background 2', 'help' => 'Second background image for about section'],
                                            'testimonial_section_bg' => ['label' => 'Testimonial Section Background', 'help' => 'Background for testimonials/reviews section'],
                                            'footer_image' => ['label' => 'Footer Background Image', 'help' => 'Background image for the footer area']
                                        ];
                                        @endphp

                                        @foreach($backgroundFields as $key => $info)
                                            <div class="col-md-6 mb-3">
                                                <div class="card border h-100">
                                                    <div class="card-body">
                                                        <label class="form-label">{{ $info['label'] }}</label>
                                                        <p class="text-muted small mb-2">{{ $info['help'] }}</p>
                                                        @if(Setting::getValue($key))
                                                            <div class="mb-2">
                                                                <img src="{{ asset('storage/' . Setting::getValue($key)) }}" alt="{{ $info['label'] }}" class="img-fluid rounded" style="max-height: 100px;">
                                                            </div>
                                                            <div class="d-flex gap-2">
                                                                <input type="file" name="{{ $key }}" class="form-control form-control-sm" accept="image/*">
                                                                <a href="{{ route('admin.website-settings.backgrounds.delete', $key) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this image?')">
                                                                    <i class="isax isax-trash"></i>
                                                                </a>
                                                            </div>
                                                        @else
                                                            <input type="file" name="{{ $key }}" class="form-control" accept="image/*">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Backgrounds
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Flight Pricing Settings -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#flight-pricing-collapse" aria-expanded="false" aria-controls="flight-pricing-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Flight Pricing Settings</h5>
                                    <p class="card-text mb-0">Configure tax, discount, and markup rates for flight pricing.</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>
                        <div id="flight-pricing-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.flight-pricing.update') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Tax Rate (%)</label>
                                                <input type="number" name="flight_tax_rate" class="form-control" value="{{ $flightTaxRate }}" min="0" max="100" step="0.01">
                                                <small class="text-muted">Percentage of tax to add to flight prices</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Discount Rate (%)</label>
                                                <input type="number" name="flight_discount_rate" class="form-control" value="{{ $flightDiscountRate }}" min="0" max="100" step="0.01">
                                                <small class="text-muted">Percentage discount to apply</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Markup Rate (%)</label>
                                                <input type="number" name="flight_markup_rate" class="form-control" value="{{ $flightMarkupRate }}" min="0" max="100" step="0.01">
                                                <small class="text-muted">Percentage markup/profit margin</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" name="flight_tax_enabled" value="1" id="flight_tax_enabled" {{ $flightTaxEnabled ? 'checked' : '' }}>
                                                <label class="form-check-label" for="flight_tax_enabled">
                                                    Enable tax display on flights
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" name="flight_discount_enabled" value="1" id="flight_discount_enabled" {{ $flightDiscountEnabled ? 'checked' : '' }}>
                                                <label class="form-check-label" for="flight_discount_enabled">
                                                    Enable discount display on flights
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Flight Pricing
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Theme Settings -->
                    <div class="card mb-4">
                        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#theme-settings-collapse" aria-expanded="false" aria-controls="theme-settings-collapse" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">Theme Settings</h5>
                                    <p class="card-text mb-0">Select website color theme (light or dark mode).</p>
                                </div>
                                <i class="isax isax-arrow-right-1 toggle-icon"></i>
                            </div>
                        </div>
                        <div id="theme-settings-collapse" class="collapse">
                            <div class="card-body">
                                <form action="{{ route('admin.website-settings.theme.update') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Website Theme</label>
                                                <select name="theme" class="form-select" required>
                                                    <option value="light" {{ $theme == 'light' ? 'selected' : '' }}>Light Mode</option>
                                                    <option value="dark" {{ $theme == 'dark' ? 'selected' : '' }}>Dark Mode</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="isax isax-tick-circle me-2"></i>Update Theme
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function showDeletePrompt(button) {
            if (confirm('Are you sure you want to delete this image?')) {
                const formId = button.getAttribute('data-form-id');
                document.getElementById(formId).submit();
            }
        }
    </script>
@endsection
