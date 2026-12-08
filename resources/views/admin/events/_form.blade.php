<div class="card mb-4">
    <div class="card-header fw-semibold">Basic Information</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Event Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $event?->name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select" required>
                    @foreach(['sports','travel','music','networking','corporate'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $event?->category) === $cat ? 'selected' : '' }}>
                        {{ ucfirst($cat) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Short Description <small class="text-muted">(shown on card)</small></label>
                <input type="text" name="short_description" class="form-control" maxlength="500"
                       value="{{ old('short_description', $event?->short_description) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Full Description</label>
                <textarea name="description" class="form-control" rows="5">{{ old('description', $event?->description) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">What's Included <small class="text-muted">(one item per line)</small></label>
                <textarea name="what_to_expect" class="form-control" rows="4"
                          placeholder="Free parking&#10;Complimentary drinks&#10;VIP lounge access">{{ old('what_to_expect', $event ? implode("\n", $event->what_to_expect ?? []) : '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header fw-semibold">Date, Time & Venue</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Start Date & Time *</label>
                <input type="datetime-local" name="start_date" class="form-control"
                       value="{{ old('start_date', $event?->start_date?->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">End Date & Time</label>
                <input type="datetime-local" name="end_date" class="form-control"
                       value="{{ old('end_date', $event?->end_date?->format('Y-m-d\TH:i')) }}">
            </div>
            <div class="col-md-8">
                <label class="form-label">Venue *</label>
                <input type="text" name="venue" class="form-control" value="{{ old('venue', $event?->venue) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="{{ old('city', $event?->city) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control" value="{{ old('country', $event?->country) }}" placeholder="Kenya">
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header fw-semibold">Organiser</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Organiser Name</label>
                <input type="text" name="organiser" class="form-control" value="{{ old('organiser', $event?->organiser) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Organiser Email</label>
                <input type="email" name="organiser_email" class="form-control" value="{{ old('organiser_email', $event?->organiser_email) }}">
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header fw-semibold">Media</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Thumbnail <small class="text-muted">(card image, max 4MB)</small></label>
                @if($event?->thumbnail)
                <div class="mb-2"><img src="{{ asset('storage/' . $event->thumbnail) }}" height="80" class="rounded"></div>
                @endif
                <input type="file" name="thumbnail" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">Banner <small class="text-muted">(hero image, max 8MB)</small></label>
                @if($event?->banner)
                <div class="mb-2"><img src="{{ asset('storage/' . $event->banner) }}" height="80" class="rounded"></div>
                @endif
                <input type="file" name="banner" class="form-control" accept="image/*">
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header fw-semibold">Visibility</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                           {{ old('is_active', $event?->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active (visible to public)</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                           {{ old('is_featured', $event?->is_featured) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isFeatured">Featured</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header fw-semibold d-flex align-items-center justify-content-between">
        <span>Awards &amp; Voting</span>
        <span class="badge bg-light text-dark fw-normal">Optional</span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="has_awards" value="1" id="hasAwards"
                           {{ old('has_awards', $event?->has_awards) ? 'checked' : '' }}>
                    <label class="form-check-label" for="hasAwards">
                        This is a voting event (awards with categories, nominees and a ballot)
                    </label>
                </div>
                <p class="text-muted small mb-0 mt-2">
                    Turn this on for award shows. You then add categories and nominees in
                    <strong>Admin → Awards</strong>, and the public event page shows the ballot so people can
                    nominate and vote. Leave it off for ordinary ticketed events.
                </p>
            </div>

            <div class="col-12" id="awardsDates" style="{{ old('has_awards', $event?->has_awards) ? '' : 'display:none;' }}">
                <hr class="my-2">
                <p class="text-muted small mb-2">
                    <strong>Nominations and voting dates.</strong> Set them once here. Every category you add
                    afterwards inherits these dates, so you are never asked again.
                </p>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Nominations open</label>
                        <input type="datetime-local" name="awards_nominations_open_at" class="form-control"
                               value="{{ old('awards_nominations_open_at', optional($event?->awards_nominations_open_at)->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nominations close</label>
                        <input type="datetime-local" name="awards_nominations_close_at" class="form-control"
                               value="{{ old('awards_nominations_close_at', optional($event?->awards_nominations_close_at)->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Voting open</label>
                        <input type="datetime-local" name="awards_voting_open_at" class="form-control"
                               value="{{ old('awards_voting_open_at', optional($event?->awards_voting_open_at)->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Voting close</label>
                        <input type="datetime-local" name="awards_voting_close_at" class="form-control"
                               value="{{ old('awards_voting_close_at', optional($event?->awards_voting_close_at)->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @if($event?->has_awards)
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.awards.index', ['event_id' => $event->id]) }}"
                           class="btn btn-primary btn-sm">
                            <i class="isax isax-cup me-1"></i> Manage categories &amp; nominees
                        </a>
                        <a href="{{ route('events.show', $event->slug) }}#awards" target="_blank"
                           class="btn btn-outline-secondary btn-sm">
                            View public page
                        </a>
                    </div>
                @else
                    <p class="text-muted small mb-0">
                        Save the event first, then the awards screen opens for it.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    var toggle = document.getElementById('hasAwards');
    var box = document.getElementById('awardsDates');
    if (!toggle || !box) return;

    function sync() { box.style.display = toggle.checked ? '' : 'none'; }

    toggle.addEventListener('change', sync);
    sync();
})();
</script>
@endpush
