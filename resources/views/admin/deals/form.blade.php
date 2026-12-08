<?php $page = "admin-deals"; ?>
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-1">{{ $deal->exists ? 'Edit Deal' : 'Add Deal' }}</h4>
                            <p class="text-muted mb-0">
                                {{ $deal->exists ? 'Update the details of this travel deal.' : 'Create a new deal for the homepage and deals pages.' }}
                            </p>
                        </div>
                        <a href="{{ route('admin.deals.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to deals
                        </a>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Please fix the following:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ $action }}">
                                @csrf
                                @if($method !== 'POST')
                                    @method($method)
                                @endif

                                <h6 class="mb-3">Destination</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Destination <span class="text-danger">*</span></label>
                                        <input type="text" name="destination" class="form-control"
                                               value="{{ old('destination', $deal->destination) }}" required maxlength="255">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Country <span class="text-danger">*</span></label>
                                        <input type="text" name="country" class="form-control"
                                               value="{{ old('country', $deal->country) }}" required maxlength="255">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Departing from <span class="text-danger">*</span></label>
                                        <input type="text" name="from_location" class="form-control"
                                               value="{{ old('from_location', $deal->from_location) }}" required maxlength="255">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">From code <span class="text-danger">*</span></label>
                                        <input type="text" name="from_code" class="form-control text-uppercase"
                                               value="{{ old('from_code', $deal->from_code) }}" required
                                               minlength="3" maxlength="3" placeholder="NBO">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">To code <span class="text-danger">*</span></label>
                                        <input type="text" name="to_code" class="form-control text-uppercase"
                                               value="{{ old('to_code', $deal->to_code) }}" required
                                               minlength="3" maxlength="3" placeholder="DXB">
                                    </div>
                                </div>

                                <h6 class="mb-3">Pricing</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label">Price <span class="text-danger">*</span></label>
                                        <input type="number" name="price" step="0.01" min="0" class="form-control"
                                               value="{{ old('price', $deal->price) }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Currency <span class="text-danger">*</span></label>
                                        <input type="text" name="currency" class="form-control text-uppercase"
                                               value="{{ old('currency', $deal->currency ?: 'USD') }}" required
                                               minlength="3" maxlength="3" placeholder="USD">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Provider</label>
                                        <input type="text" name="provider" class="form-control"
                                               value="{{ old('provider', $deal->provider) }}" maxlength="100"
                                               placeholder="Duffel, Viator...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Valid from</label>
                                        <input type="date" name="start_date" class="form-control"
                                               value="{{ old('start_date', optional($deal->start_date)->format('Y-m-d')) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Valid until</label>
                                        <input type="date" name="end_date" class="form-control"
                                               value="{{ old('end_date', optional($deal->end_date)->format('Y-m-d')) }}">
                                    </div>
                                </div>

                                <h6 class="mb-3">Presentation</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Image URL</label>
                                        <input type="text" name="image" class="form-control"
                                               value="{{ old('image', $deal->image) }}" maxlength="2000">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Booking URL</label>
                                        <input type="text" name="url" class="form-control"
                                               value="{{ old('url', $deal->url) }}" maxlength="2000">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" rows="3" class="form-control"
                                                  maxlength="5000">{{ old('description', $deal->description) }}</textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Display order</label>
                                        <input type="number" name="display_order" min="0" max="9999" class="form-control"
                                               value="{{ old('display_order', $deal->display_order ?? 0) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Region</label>
                                        <input type="text" name="geolocation_region" class="form-control"
                                               value="{{ old('geolocation_region', $deal->geolocation_region ?: 'global') }}"
                                               maxlength="50">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Origin country</label>
                                        <input type="text" name="origin_country" class="form-control text-uppercase"
                                               value="{{ old('origin_country', $deal->origin_country) }}"
                                               minlength="2" maxlength="2" placeholder="KE">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Dest country</label>
                                        <input type="text" name="dest_country" class="form-control text-uppercase"
                                               value="{{ old('dest_country', $deal->dest_country) }}"
                                               minlength="2" maxlength="2" placeholder="AE">
                                    </div>
                                </div>

                                <h6 class="mb-3">Visibility</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                   id="is_active" @checked(old('is_active', $deal->is_active ?? true))>
                                            <label class="form-check-label" for="is_active">Active</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                                                   id="is_featured" @checked(old('is_featured', $deal->is_featured))>
                                            <label class="form-check-label" for="is_featured">Featured</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_global_featured" value="1"
                                                   id="is_global_featured" @checked(old('is_global_featured', $deal->is_global_featured))>
                                            <label class="form-check-label" for="is_global_featured">Global featured</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check"></i> {{ $deal->exists ? 'Save changes' : 'Create deal' }}
                                    </button>
                                    <a href="{{ route('admin.deals.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->
@endsection
