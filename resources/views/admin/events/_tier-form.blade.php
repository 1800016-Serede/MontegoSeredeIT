<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Tier Name *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $tier?->name) }}"
               placeholder="e.g. General, VIP, Early Bird" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Price *</label>
        <input type="number" name="price" class="form-control" step="0.01" min="0"
               value="{{ old('price', $tier?->price) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Currency</label>
        <input type="text" name="currency" class="form-control" value="{{ old('currency', $tier?->currency ?? 'KES') }}" maxlength="10">
    </div>
    <div class="col-md-4">
        <label class="form-label">Capacity *</label>
        <input type="number" name="capacity" class="form-control" min="1"
               value="{{ old('capacity', $tier?->capacity) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Max Per Order</label>
        <input type="number" name="max_per_order" class="form-control" min="1" max="20"
               value="{{ old('max_per_order', $tier?->max_per_order ?? 10) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control"
               value="{{ old('sort_order', $tier?->sort_order ?? 0) }}">
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control"
               value="{{ old('description', $tier?->description) }}" placeholder="Short description of this tier">
    </div>
    <div class="col-12">
        <label class="form-label">What's Included <small class="text-muted">(one item per line)</small></label>
        <textarea name="inclusions" class="form-control" rows="3"
                  placeholder="Access to main stage&#10;Complimentary drink&#10;Parking">{{ old('inclusions', $tier ? implode("\n", $tier->inclusions ?? []) : '') }}</textarea>
    </div>
    <div class="col-md-4">
        <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $tier?->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
    </div>
</div>
