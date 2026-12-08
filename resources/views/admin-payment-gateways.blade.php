<?php $page="admin-payment-gateways";?>
@extends('layout.mainlayout')
@section('content')

    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <div class="col-xl-9 col-lg-8">
                    @if(session('status'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Module Upload Card -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="isax isax-import me-2"></i>Install Payment Module</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ url('admin-payment-gateways/upload-module') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row align-items-end">
                                    <div class="col-lg-8">
                                        <label class="form-label">Upload Module ZIP File</label>
                                        <input type="file" class="form-control" name="module_file" accept=".zip">
                                        <small class="text-muted">Upload a payment gateway module package (.zip)</small>
                                    </div>
                                    <div class="col-lg-4">
                                        <button type="submit" class="btn btn-outline-primary w-100">
                                            <i class="isax isax-import me-1"></i>Install Module
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Payment Gateways Form -->
                    <form method="POST" action="{{ url('admin-payment-gateways') }}">
                        @csrf
                        
                        @php
                            $gatewayService = new \App\Services\PaymentGatewayService();
                            $defaultGateways = $gatewayService->getDefaultGateways();
                        @endphp

                        @foreach($defaultGateways as $gatewayName => $gatewayConfig)
                            @php 
                                $gw = $gateways->firstWhere('name', $gatewayName); 
                                $isEnabled = $gw && ($gw->enabled || $gw->is_active);
                                $settings = $gw ? ($gw->settings ?? $gw->config ?? []) : [];
                            @endphp
                            
                            <div class="card mb-3">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="{{ $gatewayConfig['icon'] ?? 'isax isax-card' }} me-2 fs-20"></i>
                                            <div>
                                                <h6 class="mb-0">{{ $gatewayConfig['display_name'] ?? ucfirst($gatewayName) }}</h6>
                                                <small class="text-muted">{{ $gatewayConfig['description'] ?? '' }}</small>
                                            </div>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input gateway-toggle" type="checkbox" role="switch" 
                                                   id="{{ $gatewayName }}_enabled" 
                                                   name="{{ $gatewayName }}[enabled]" value="1" 
                                                   {{ $isEnabled ? 'checked' : '' }}
                                                   data-gateway="{{ $gatewayName }}">
                                            <label class="form-check-label" for="{{ $gatewayName }}_enabled">
                                                {{ $isEnabled ? 'Enabled' : 'Disabled' }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body gateway-fields" id="{{ $gatewayName }}_fields" style="{{ $isEnabled ? '' : 'display:none;' }}">
                                    <div class="row gy-3">
                                        <!-- Support badges -->
                                        <div class="col-12">
                                            <div class="d-flex gap-2 mb-3">
                                                @if($gatewayConfig['supports_cards'] ?? false)
                                                    <span class="badge bg-primary-subtle text-primary"><i class="isax isax-card me-1"></i>Cards</span>
                                                @endif
                                                @if($gatewayConfig['supports_mobile'] ?? false)
                                                    <span class="badge bg-success-subtle text-success"><i class="isax isax-mobile me-1"></i>Mobile Money</span>
                                                @endif
                                                @if($gatewayConfig['supports_bank'] ?? false)
                                                    <span class="badge bg-info-subtle text-info"><i class="isax isax-bank me-1"></i>Bank Transfer</span>
                                                @endif
                                                @if(!empty($gatewayConfig['countries']))
                                                    <span class="badge bg-secondary-subtle text-secondary">
                                                        <i class="isax isax-global me-1"></i>{{ implode(', ', $gatewayConfig['countries']) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Dynamic fields based on gateway config -->
                                        @foreach($gatewayConfig['fields'] ?? [] as $fieldKey => $fieldConfig)
                                            <div class="col-lg-6">
                                                <label class="form-label">
                                                    {{ $fieldConfig['label'] ?? ucfirst(str_replace('_', ' ', $fieldKey)) }}
                                                    @if($fieldConfig['required'] ?? false)
                                                        <span class="text-danger">*</span>
                                                    @endif
                                                </label>
                                                @if(($fieldConfig['type'] ?? 'text') === 'select')
                                                    <select class="form-select" name="{{ $gatewayName }}[{{ $fieldKey }}]">
                                                        @foreach($fieldConfig['options'] ?? [] as $option)
                                                            <option value="{{ $option }}" {{ ($settings[$fieldKey] ?? '') === $option ? 'selected' : '' }}>
                                                                {{ ucfirst($option) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @elseif(($fieldConfig['type'] ?? 'text') === 'password')
                                                    <div class="input-group">
                                                        <input type="password" class="form-control" 
                                                               name="{{ $gatewayName }}[{{ $fieldKey }}]" 
                                                               value="{{ $settings[$fieldKey] ?? '' }}"
                                                               id="{{ $gatewayName }}_{{ $fieldKey }}">
                                                        <button class="btn btn-outline-secondary toggle-password" type="button"
                                                                data-target="{{ $gatewayName }}_{{ $fieldKey }}">
                                                            <i class="isax isax-eye"></i>
                                                        </button>
                                                    </div>
                                                @else
                                                    <input type="text" class="form-control" 
                                                           name="{{ $gatewayName }}[{{ $fieldKey }}]" 
                                                           value="{{ $settings[$fieldKey] ?? '' }}">
                                                @endif
                                            </div>
                                        @endforeach

                                        <!-- Webhook/Callback URL (read-only) -->
                                        @if($gatewayName !== 'bank_transfer')
                                        <div class="col-lg-6">
                                            <label class="form-label">Callback URL</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control bg-light" readonly 
                                                       value="{{ url('/payment/' . $gatewayName . '/callback') }}" 
                                                       id="{{ $gatewayName }}_callback">
                                                <button class="btn btn-outline-secondary copy-btn" type="button"
                                                        data-target="{{ $gatewayName }}_callback">
                                                    <i class="isax isax-copy"></i>
                                                </button>
                                            </div>
                                            <small class="text-muted">Use this URL in your {{ $gatewayConfig['display_name'] }} dashboard</small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Installed Modules -->
                        @php $modules = $gateways->where('is_module', true); @endphp
                        @if($modules->count() > 0)
                            <h6 class="mb-3 mt-4"><i class="isax isax-box me-2"></i>Installed Modules</h6>
                            @foreach($modules as $module)
                                <div class="card mb-3 border-primary">
                                    <div class="card-header bg-primary-subtle">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="{{ $module->icon ?? 'isax isax-box' }} me-2 fs-20"></i>
                                                <div>
                                                    <h6 class="mb-0">{{ $module->display_name ?? ucfirst($module->name) }}</h6>
                                                    <small class="text-muted">v{{ $module->version ?? '1.0.0' }} - Module</small>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="{{ $module->name }}[enabled]" value="1" 
                                                           {{ $module->isEnabled() ? 'checked' : '' }}>
                                                </div>
                                                <form method="POST" action="{{ url('admin-payment-gateways/uninstall/' . $module->name) }}" 
                                                      onsubmit="return confirm('Are you sure you want to uninstall this module?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="isax isax-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="isax isax-tick-circle me-2"></i>Save All Gateways
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Toggle gateway fields visibility
    document.querySelectorAll('.gateway-toggle').forEach(function(toggle){
        toggle.addEventListener('change', function(){
            var gateway = this.dataset.gateway;
            var fields = document.getElementById(gateway + '_fields');
            var label = this.nextElementSibling;
            
            if (this.checked) {
                fields.style.display = 'block';
                label.textContent = 'Enabled';
            } else {
                fields.style.display = 'none';
                label.textContent = 'Disabled';
            }
        });
    });

    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(function(btn){
        btn.addEventListener('click', function(){
            var targetId = this.dataset.target;
            var input = document.getElementById(targetId);
            var icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'isax isax-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'isax isax-eye';
            }
        });
    });

    // Copy to clipboard
    document.querySelectorAll('.copy-btn').forEach(function(btn){
        btn.addEventListener('click', function(){
            var targetId = this.dataset.target;
            var input = document.getElementById(targetId);
            input.select();
            document.execCommand('copy');
            
            var icon = this.querySelector('i');
            icon.className = 'isax isax-tick-circle text-success';
            setTimeout(function(){
                icon.className = 'isax isax-copy';
            }, 2000);
        });
    });
});
</script>
@endsection
