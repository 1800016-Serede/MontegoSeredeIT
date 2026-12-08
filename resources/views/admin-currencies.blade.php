<?php $page="admin-currencies";?>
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

                <!-- Currencies Management -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h6>Currency Management</h6>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCurrencyModal">
                                <i class="isax isax-add me-1"></i>Add Currency
                            </button>
                        </div>
                        <div class="card-body">

                            <!-- Bulk Actions -->
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-outline-primary btn-sm me-2" id="updateRatesBtn">
                                        <i class="isax isax-refresh me-1"></i>Update Exchange Rates
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" id="saveRatesBtn" style="display: none;">
                                        <i class="isax isax-tick-circle me-1"></i>Save Changes
                                    </button>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="text-muted me-2">Show:</span>
                                    <select class="form-select form-select-sm" style="width: auto;" id="statusFilter">
                                        <option value="all">All Currencies</option>
                                        <option value="active">Active Only</option>
                                        <option value="inactive">Inactive Only</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Currencies Table -->
                            <div class="table-responsive">
                                <table class="table table-hover" id="currenciesTable">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Name</th>
                                            <th>Symbol</th>
                                            <th>Exchange Rate</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($currencies as $currency)
                                        <tr data-id="{{ $currency->id }}">
                                            <td>
                                                <strong>{{ $currency->code }}</strong>
                                            </td>
                                            <td>{{ $currency->name }}</td>
                                            <td>{{ $currency->symbol }}</td>
                                            <td>
                                                <input type="number" step="0.000001" class="form-control form-control-sm exchange-rate-input"
                                                       value="{{ $currency->exchange_rate }}" data-original="{{ $currency->exchange_rate }}"
                                                       style="width: 100px;">
                                            </td>
                                            <td>
                                                <span class="badge {{ $currency->is_active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $currency->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-1 edit-btn"
                                                            data-bs-toggle="modal" data-bs-target="#editCurrencyModal"
                                                            data-id="{{ $currency->id }}" data-name="{{ $currency->name }}"
                                                            data-code="{{ $currency->code }}" data-symbol="{{ $currency->symbol }}"
                                                            data-rate="{{ $currency->exchange_rate }}" data-active="{{ $currency->is_active }}">
                                                        <i class="isax isax-edit-2"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-warning me-1 toggle-btn"
                                                            data-id="{{ $currency->id }}" data-active="{{ $currency->is_active }}">
                                                        <i class="isax isax-{{ $currency->is_active ? 'eye-slash' : 'eye' }}"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn"
                                                            data-id="{{ $currency->id }}" data-code="{{ $currency->code }}">
                                                        <i class="isax isax-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No currencies found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            {{ $currencies->links() }}
                        </div>
                    </div>
                </div>
                <!-- /Currencies Management -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Add Currency Modal -->
    <div class="modal fade" id="addCurrencyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Currency</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addCurrencyForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Currency Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Currency Code</label>
                                    <input type="text" class="form-control" name="code" maxlength="3" required style="text-transform: uppercase;">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Symbol</label>
                                    <input type="text" class="form-control" name="symbol" maxlength="10" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Exchange Rate (to USD)</label>
                                    <input type="number" step="0.000001" class="form-control" name="exchange_rate" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="addIsActive" checked>
                                <label class="form-check-label" for="addIsActive">
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Currency</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Currency Modal -->
    <div class="modal fade" id="editCurrencyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Currency</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editCurrencyForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="currency_id" id="editCurrencyId">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Currency Name</label>
                                    <input type="text" class="form-control" name="name" id="editName" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Currency Code</label>
                                    <input type="text" class="form-control" name="code" id="editCode" maxlength="3" required style="text-transform: uppercase;">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Symbol</label>
                                    <input type="text" class="form-control" name="symbol" id="editSymbol" maxlength="10" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Exchange Rate (to USD)</label>
                                    <input type="number" step="0.000001" class="form-control" name="exchange_rate" id="editExchangeRate" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive">
                                <label class="form-check-label" for="editIsActive">
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Currency</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Add Currency
    $('#addCurrencyForm').submit(function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        $.ajax({
            url: '{{ route("admin-currencies.store") }}',
            type: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    $('#addCurrencyModal').modal('hide');
                    $('#addCurrencyForm')[0].reset();
                    location.reload();
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                if (errors) {
                    let errorText = '';
                    for (const field in errors) {
                        errorText += errors[field].join('\n') + '\n';
                    }
                    alert(errorText);
                }
            }
        });
    });

    // Edit Currency - Populate Modal
    $('.edit-btn').click(function() {
        const currency = $(this).data();
        $('#editCurrencyId').val(currency.id);
        $('#editName').val(currency.name);
        $('#editCode').val(currency.code);
        $('#editSymbol').val(currency.symbol);
        $('#editExchangeRate').val(currency.rate);
        $('#editIsActive').prop('checked', currency.active == 1);
    });

    // Update Currency
    $('#editCurrencyForm').submit(function(e) {
        e.preventDefault();

        const currencyId = $('#editCurrencyId').val();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        $.ajax({
            url: '{{ url("/admin-currencies") }}/' + currencyId,
            type: 'PUT',
            data: data,
            success: function(response) {
                if (response.success) {
                    $('#editCurrencyModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                if (errors) {
                    let errorText = '';
                    for (const field in errors) {
                        errorText += errors[field].join('\n') + '\n';
                    }
                    alert(errorText);
                }
            }
        });
    });

    // Delete Currency
    $('.delete-btn').click(function() {
        const currency = $(this).data();
        if (!confirm(`Are you sure you want to delete ${currency.code}?`)) {
            return;
        }

        $.ajax({
            url: '{{ url("/admin-currencies") }}/' + currency.id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            },
            error: function(xhr) {
                alert(xhr.responseJSON.message || 'Failed to delete currency');
            }
        });
    });

    // Toggle Currency Status
    $('.toggle-btn').click(function() {
        const currency = $(this).data();

        $.ajax({
            url: '{{ url("/admin-currencies") }}/' + currency.id + '/toggle',
            type: 'PATCH',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to update currency status');
            }
        });
    });

    // Exchange Rate Management
    let ratesChanged = false;

    $('.exchange-rate-input').on('input', function() {
        ratesChanged = true;
        $('#saveRatesBtn').show();
    });

    $('#updateRatesBtn').click(function() {
        if (!confirm('This will fetch latest exchange rates from an external API. Continue?')) {
            return;
        }

        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="isax isax-refresh me-1 spin"></i>Fetching...');

        $.ajax({
            url: '{{ route("admin-currencies.fetch-rates") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    // Reload page to show updated rates
                    window.location.reload();
                } else {
                    alert('Failed to fetch exchange rates');
                }
            },
            error: function(xhr) {
                alert('Error fetching exchange rates: ' + (xhr.responseJSON?.message || 'Unknown error'));
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="isax isax-refresh me-1"></i>Update Exchange Rates');
            }
        });
    });

    $('#saveRatesBtn').click(function() {
        const rates = {};
        $('.exchange-rate-input').each(function() {
            const $input = $(this);
            const currencyId = $input.closest('tr').data('id');
            const newRate = parseFloat($input.val());

            if (!isNaN(newRate) && newRate > 0) {
                rates[currencyId] = newRate;
            }
        });

        if (Object.keys(rates).length === 0) {
            alert('No valid rates to update');
            return;
        }

        $(this).prop('disabled', true).text('Saving...');

        $.ajax({
            url: '{{ route("admin-currencies.update-rates") }}',
            type: 'POST',
            data: {
                rates: rates,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    ratesChanged = false;
                    $('#saveRatesBtn').hide();
                    $('.exchange-rate-input').each(function() {
                        const $input = $(this);
                        $input.data('original', $input.val());
                    });
                    alert('Exchange rates updated successfully');
                }
                $('#saveRatesBtn').prop('disabled', false).text('Save Changes');
            },
            error: function(xhr) {
                alert('Failed to update exchange rates');
                $('#saveRatesBtn').prop('disabled', false).text('Save Changes');
            }
        });
    });

    // Status Filter
    $('#statusFilter').change(function() {
        const filter = $(this).val();
        const rows = $('#currenciesTable tbody tr');

        rows.each(function() {
            const $row = $(this);
            const isActive = $row.find('.badge').text().trim() === 'Active';

            switch(filter) {
                case 'active':
                    $row.toggle(isActive);
                    break;
                case 'inactive':
                    $row.toggle(!isActive);
                    break;
                default:
                    $row.show();
            }
        });
    });

    // Warn about unsaved changes
    $(window).on('beforeunload', function() {
        if (ratesChanged) {
            return 'You have unsaved exchange rate changes. Are you sure you want to leave?';
        }
    });
});
</script>
@endpush