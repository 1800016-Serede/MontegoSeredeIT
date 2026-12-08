<?php
$page="admin-esim-destinations";
?>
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

                <!-- Main Content -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Add eSIM Destination</h5>
                        </div>
                        <div class="card-body">
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('admin.esim-destinations.store') }}" method="POST">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Destination Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" 
                                                   placeholder="e.g., Thailand, Europe, Global" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Type <span class="text-danger">*</span></label>
                                            <select name="type" class="form-select" id="destType" required>
                                                <option value="country" {{ old('type') === 'country' ? 'selected' : '' }}>Country</option>
                                                <option value="region" {{ old('type') === 'region' ? 'selected' : '' }}>Region</option>
                                                <option value="global" {{ old('type') === 'global' ? 'selected' : '' }}>Global</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3" id="countryCodeField">
                                            <label class="form-label">Country Code (ISO 2-letter)</label>
                                            <input type="text" name="country_code" class="form-control" value="{{ old('country_code') }}" 
                                                   placeholder="e.g., TH, US, GB" maxlength="3">
                                            <small class="text-muted">Used to auto-generate flag. Leave empty for regions.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Price per Day <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" step="0.01" name="price_per_day" class="form-control" 
                                                       value="{{ old('price_per_day') }}" placeholder="1.52" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Currency</label>
                                            <select name="currency" class="form-select">
                                                <option value="USD" {{ old('currency', 'USD') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                                                <option value="EUR" {{ old('currency') === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                                <option value="GBP" {{ old('currency') === 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Coverage Info</label>
                                            <input type="text" name="coverage_info" class="form-control" value="{{ old('coverage_info') }}" 
                                                   placeholder="e.g., 40+ countries, High-speed 4G/5G">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3" id="countriesCountField">
                                            <label class="form-label">Countries Count</label>
                                            <input type="number" name="countries_count" class="form-control" 
                                                   value="{{ old('countries_count') }}" placeholder="40">
                                            <small class="text-muted">For regions/global</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Display Order</label>
                                            <input type="number" name="display_order" class="form-control" 
                                                   value="{{ old('display_order', 0) }}" placeholder="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Custom Flag URL (Optional)</label>
                                    <input type="url" name="flag_url" class="form-control" value="{{ old('flag_url') }}" 
                                           placeholder="https://example.com/flag.png">
                                    <small class="text-muted">Leave empty to auto-generate from country code</small>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_popular" class="form-check-input" id="isPopular"
                                                   {{ old('is_popular') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isPopular">
                                                <i class="isax isax-star text-warning me-1"></i>Mark as Popular
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_best_value" class="form-check-input" id="isBestValue"
                                                   {{ old('is_best_value') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isBestValue">
                                                <i class="isax isax-tag text-success me-1"></i>Best Value Badge
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" checked
                                                   {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isActive">
                                                <i class="isax isax-tick-circle text-primary me-1"></i>Active
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="isax isax-add me-1"></i>Add Destination
                                    </button>
                                    <a href="{{ route('admin.esim-destinations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Country Codes Reference -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="isax isax-flag me-2"></i>Common Country Codes</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <small class="text-muted d-block mb-2"><strong>Asia</strong></small>
                                    <small>TH - Thailand<br>JP - Japan<br>CN - China<br>KR - South Korea<br>SG - Singapore</small>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block mb-2"><strong>Europe</strong></small>
                                    <small>GB - United Kingdom<br>DE - Germany<br>FR - France<br>IT - Italy<br>ES - Spain</small>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block mb-2"><strong>Americas</strong></small>
                                    <small>US - United States<br>CA - Canada<br>MX - Mexico<br>BR - Brazil<br>AR - Argentina</small>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block mb-2"><strong>Middle East / Africa</strong></small>
                                    <small>AE - UAE<br>EG - Egypt<br>TR - Turkey<br>ZA - South Africa<br>KE - Kenya</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Main Content -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@section('script')
<script>
document.getElementById('destType').addEventListener('change', function() {
    const type = this.value;
    const countryCodeField = document.getElementById('countryCodeField');
    const countriesCountField = document.getElementById('countriesCountField');
    
    if (type === 'country') {
        countryCodeField.style.display = '';
        countriesCountField.style.display = 'none';
    } else {
        countryCodeField.style.display = 'none';
        countriesCountField.style.display = '';
    }
});
// Trigger on page load
document.getElementById('destType').dispatchEvent(new Event('change'));
</script>
@endsection
