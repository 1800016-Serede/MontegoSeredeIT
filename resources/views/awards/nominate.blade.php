<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('meta_description', 'Nominate someone for ' . $category->name . ' at ' . $event->name . '.')

@section('content')
<style>
:root {
    --aw-accent: #fc4c00;
    --aw-accent-soft: #fff1ec;
    --aw-ink:    #14161c;
    --aw-sub:    #5b6270;
    --aw-muted:  #878a99;
    --aw-border: #e9ebf0;
    --aw-bg:     #f8f9fc;
    --aw-green:  #0f9d58;
}
body { background: var(--aw-bg); }

/* header */
.aw-head { background: #10131a; color: #fff; padding: 110px 0 44px; position: relative; overflow: hidden; }
.aw-head::after {
    content: ''; position: absolute; inset: 0; pointer-events: none;
    background: radial-gradient(ellipse 50% 80% at 85% 20%, rgba(252,76,0,.18) 0%, transparent 70%);
}
.aw-head h1 { color: #fff; font-family: 'Syne', sans-serif; font-weight: 800; font-size: clamp(1.7rem, 4vw, 2.5rem); margin-bottom: 8px; line-height: 1.15; }
.aw-head .crumb { font-size: .82rem; color: rgba(255,255,255,.55); margin-bottom: 12px; }
.aw-head .crumb a { color: rgba(255,255,255,.85); text-decoration: none; }
.aw-head .crumb a:hover { color: #fff; }
.aw-head p { color: rgba(255,255,255,.75) !important; max-width: 620px; margin-bottom: 0; }
.aw-window-pill {
    display: inline-flex; align-items: center; gap: 8px; margin-top: 16px;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16);
    border-radius: 50px; padding: 7px 15px; font-size: .82rem; color: rgba(255,255,255,.9);
}
.aw-window-pill .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--aw-green); }

/* body */
.aw-body { padding: 34px 0 80px; }
.aw-panel {
    background: #fff; border: 1px solid var(--aw-border); border-radius: 16px;
    padding: 26px; margin-bottom: 18px;
}
.aw-panel h4 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.06rem; margin-bottom: 3px; }
.aw-panel .sub { color: var(--aw-muted); font-size: .86rem; margin-bottom: 20px; }
.form-label { font-size: .8rem; font-weight: 600; color: var(--aw-sub); margin-bottom: 6px; }
.form-control, .form-select {
    border: 1px solid #e2e5ec; border-radius: 10px; padding: 11px 14px; font-size: .93rem;
    background: #fcfcfe;
}
.form-control:focus, .form-select:focus {
    border-color: var(--aw-accent); box-shadow: 0 0 0 3px rgba(252,76,0,.12); background: #fff;
}
.form-control::placeholder { color: #b3b8c5; }
.hint { font-size: .78rem; color: var(--aw-muted); margin-top: 5px; }
.btn-aw {
    background: var(--aw-accent); color: #fff; border: 0; border-radius: 50px;
    padding: 13px 26px; font-weight: 700; font-size: .95rem;
}
.btn-aw:hover { background: #e04300; color: #fff; }
.btn-aw[disabled] { opacity: .6; }

/* photo upload */
.photo-drop {
    display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
    border: 1.5px dashed #d9dde7; border-radius: 14px; padding: 16px;
    background: #fcfcfe; cursor: pointer; transition: border-color .15s, background .15s;
}
.photo-drop:hover, .photo-drop.is-drag { border-color: var(--aw-accent); background: var(--aw-accent-soft); }
.photo-preview {
    width: 78px; height: 78px; border-radius: 50%; flex: 0 0 78px;
    background: #f1f2f6; display: grid; place-items: center; overflow: hidden;
    color: var(--aw-muted); font-size: 1.4rem; border: 1px solid var(--aw-border);
}
.photo-preview img { width: 100%; height: 100%; object-fit: cover; }
.photo-copy { flex: 1 1 180px; min-width: 0; }
.photo-copy strong { display: block; font-size: .92rem; color: var(--aw-ink); margin-bottom: 2px; }
.photo-copy span { font-size: .8rem; color: var(--aw-muted); display: block; }
.photo-copy .file-name { color: var(--aw-green); font-weight: 600; margin-top: 3px; word-break: break-all; }
.photo-actions { display: flex; gap: 8px; align-items: center; }
.btn-photo {
    background: #fff; border: 1px solid #dfe3ec; border-radius: 50px;
    padding: 8px 16px; font-size: .84rem; font-weight: 600; color: var(--aw-ink);
}
.btn-photo:hover { border-color: var(--aw-ink); color: var(--aw-ink); }
.btn-photo-remove { background: none; border: 0; color: var(--aw-muted); font-size: .8rem; text-decoration: underline; }
.btn-photo-remove:hover { color: #d33f00; }

/* summary */
.aw-summary { position: sticky; top: 96px; }
.aw-sum-card { background: #10131a; color: #fff; border-radius: 16px; padding: 24px; }
.aw-sum-card .kicker { font-size: .72rem; letter-spacing: .8px; text-transform: uppercase; color: rgba(255,255,255,.55); }
.aw-sum-card h5 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.12rem; margin: 6px 0 14px; color: #fff; }
.aw-sum-row { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-top: 1px solid rgba(255,255,255,.1); font-size: .85rem; }
.aw-sum-row span { color: rgba(255,255,255,.6); }
.aw-sum-row strong { color: #fff; text-align: right; font-weight: 600; }
.aw-steps { margin: 18px 0 0; padding: 0; list-style: none; }
.aw-steps li { display: flex; gap: 10px; font-size: .82rem; color: rgba(255,255,255,.72); margin-bottom: 10px; }
.aw-steps li i { color: var(--aw-accent); margin-top: 2px; }
.aw-fee { background: var(--aw-accent-soft); border: 1px solid #ffe0d3; border-radius: 12px; padding: 12px 14px; font-size: .84rem; color: #8a3a12; margin-top: 14px; }

@media (max-width: 991px) {
    .aw-summary { position: static; margin-top: 18px; }
    .aw-panel { padding: 20px; }
}
@media (max-width: 575px) {
    .aw-head { padding: 100px 0 36px; }
    .photo-drop { flex-direction: column; align-items: flex-start; }
    .btn-aw { width: 100%; }
}
</style>

<section class="aw-head">
    <div class="container position-relative">
        <div class="crumb">
            <a href="{{ route('events.show', $event) }}">{{ $event->name }}</a>
            &nbsp;/&nbsp;
            <a href="{{ route('awards.category', ['event' => $event->slug, 'category' => $category->slug]) }}">{{ $category->name }}</a>
            &nbsp;/&nbsp; Nominate
        </div>
        <h1>Nominate for {{ $category->name }}</h1>
        <p>Tell us who deserves this award. Add a clear photo so voters recognise them on the ballot.</p>
        @php $nomWindow = $category->nominationsWindow(); @endphp
        <span class="aw-window-pill">
            <span class="dot"></span>
            Nominations {{ $nomWindow['label'] }}
            @if($category->effectiveNominationsCloseAt())
                &middot; {{ $category->effectiveNominationsCloseAt()->format('j M Y, H:i') }}
            @endif
        </span>
    </div>
</section>

<section class="aw-body">
    <div class="container">
        @if($errors->any())
            <div class="alert alert-danger" style="border-radius:12px;">
                <strong class="d-block mb-1" style="font-size:.9rem;">Please check these:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <form method="POST"
                      action="{{ route('awards.nominate.store', ['event' => $event->slug, 'category' => $category->slug]) }}"
                      enctype="multipart/form-data" id="nominateForm">
                    @csrf

                    <div class="aw-panel">
                        <h4>Who are you nominating?</h4>
                        <p class="sub">Their name and a photo are what voters will see on the ballot.</p>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="photoInput">Photo</label>
                                <label class="photo-drop" for="photoInput" id="photoDrop">
                                    <span class="photo-preview" id="photoPreview">
                                        <i class="isax isax-camera"></i>
                                    </span>
                                    <span class="photo-copy">
                                        <strong>Upload a photo</strong>
                                        <span>Drag and drop, or tap to choose. JPG, PNG or WebP, up to 4 MB.</span>
                                        <span class="file-name" id="photoName" hidden></span>
                                    </span>
                                    <span class="photo-actions">
                                        <span class="btn-photo">Choose photo</span>
                                        <button type="button" class="btn-photo-remove" id="photoRemove" hidden>Remove</button>
                                    </span>
                                </label>
                                <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/webp" hidden>
                                <div class="hint">A headshot or logo works best. Square photos look sharpest.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="name">Nominee name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                                       placeholder="e.g. Eric Omondi" required maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="organisation">Organisation</label>
                                <input type="text" id="organisation" name="organisation" class="form-control"
                                       value="{{ old('organisation') }}" placeholder="Company, crew or brand" maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="role_title">Role / title</label>
                                <input type="text" id="role_title" name="role_title" class="form-control"
                                       value="{{ old('role_title') }}" placeholder="e.g. Stand-up comedian" maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_email">Nominee email</label>
                                <input type="email" id="contact_email" name="contact_email" class="form-control"
                                       value="{{ old('contact_email') }}" placeholder="Optional" maxlength="190">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_phone">Nominee phone</label>
                                <input type="text" id="contact_phone" name="contact_phone" class="form-control"
                                       value="{{ old('contact_phone') }}" placeholder="Optional" maxlength="30">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="bio">Why do they deserve it?</label>
                                <textarea id="bio" name="bio" rows="4" class="form-control" maxlength="1500"
                                          placeholder="Two or three lines about their work this year.">{{ old('bio') }}</textarea>
                                <div class="hint">Shown under their name on the ballot. Keep it short and specific.</div>
                            </div>
                        </div>
                    </div>

                    <div class="aw-panel">
                        <h4>Your details</h4>
                        <p class="sub">So we can reach you about this nomination.</p>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="nominator_name">Your name <span class="text-danger">*</span></label>
                                <input type="text" id="nominator_name" name="nominator_name" class="form-control"
                                       value="{{ old('nominator_name') }}" required maxlength="150">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="nominator_email">Your email <span class="text-danger">*</span></label>
                                <input type="email" id="nominator_email" name="nominator_email" class="form-control"
                                       value="{{ old('nominator_email') }}" required maxlength="190">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="nominator_phone">Your phone <span class="text-danger">*</span></label>
                                <input type="text" id="nominator_phone" name="nominator_phone" class="form-control"
                                       value="{{ old('nominator_phone') }}" placeholder="0712345678" required>
                            </div>

                            @if($category->requires_nomination_payment)
                                <div class="col-md-6">
                                    <label class="form-label" for="payment_method">Pay nomination fee with</label>
                                    <select id="payment_method" name="payment_method" class="form-select">
                                        <option value="mpesa" @selected(old('payment_method') === 'mpesa')>M-Pesa</option>
                                        <option value="card" @selected(old('payment_method') === 'card')>Card</option>
                                    </select>
                                </div>
                            @endif
                        </div>

                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="consent" value="1" id="consent" @checked(old('consent')) required>
                            <label class="form-check-label" for="consent" style="font-size:.86rem;color:var(--aw-sub);">
                                I have permission from this person or business to nominate them.
                            </label>
                        </div>

                        <button type="submit" class="btn-aw mt-4" id="submitBtn">
                            Submit nomination
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="aw-summary">
                    <div class="aw-sum-card">
                        <div class="kicker">You are nominating for</div>
                        <h5>{{ $category->name }}</h5>

                        <div class="aw-sum-row">
                            <span>Event</span>
                            <strong>{{ $event->name }}</strong>
                        </div>
                        <div class="aw-sum-row">
                            <span>Nominations</span>
                            <strong>{{ $nomWindow['label'] }}</strong>
                        </div>
                        @if($category->effectiveNominationsCloseAt())
                            <div class="aw-sum-row">
                                <span>Closes</span>
                                <strong>{{ $category->effectiveNominationsCloseAt()->format('j M Y, H:i') }}</strong>
                            </div>
                        @endif
                        <div class="aw-sum-row">
                            <span>Entry fee</span>
                            <strong>
                                @if($category->requires_nomination_payment)
                                    {{ $category->currency }} {{ number_format((float) $category->nomination_fee, 0) }}
                                @else
                                    Free
                                @endif
                            </strong>
                        </div>

                        <ul class="aw-steps">
                            <li><i class="isax isax-tick-circle"></i><span>You submit their details and photo.</span></li>
                            <li><i class="isax isax-tick-circle"></i><span>
                                @if($category->require_approval)
                                    Our team reviews the nomination before it appears on the ballot.
                                @else
                                    They appear on the ballot straight away.
                                @endif
                            </span></li>
                            <li><i class="isax isax-tick-circle"></i><span>Voting opens on the published date and votes are paid per vote.</span></li>
                        </ul>

                        @if($category->requires_nomination_payment)
                            <div class="aw-fee">
                                A nomination fee of {{ $category->currency }}
                                {{ number_format((float) $category->nomination_fee, 0) }} is collected before the
                                nomination is reviewed.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var input   = document.getElementById('photoInput');
    var drop    = document.getElementById('photoDrop');
    var preview = document.getElementById('photoPreview');
    var nameEl  = document.getElementById('photoName');
    var remove  = document.getElementById('photoRemove');
    var form    = document.getElementById('nominateForm');
    var submit  = document.getElementById('submitBtn');
    var MAX     = 4 * 1024 * 1024;
    var TYPES   = ['image/jpeg', 'image/png', 'image/webp'];
    var current = null;

    function reset() {
        current = null;
        input.value = '';
        preview.innerHTML = '<i class="isax isax-camera"></i>';
        nameEl.hidden = true;
        nameEl.textContent = '';
        remove.hidden = true;
    }

    function show(file) {
        if (!file) return;
        if (TYPES.indexOf(file.type) === -1) {
            alert('Please choose a JPG, PNG or WebP photo.');
            reset();
            return;
        }
        if (file.size > MAX) {
            alert('That photo is larger than 4 MB. Please choose a smaller one.');
            reset();
            return;
        }
        current = file;
        var url = URL.createObjectURL(file);
        preview.innerHTML = '<img alt="" src="' + url + '">';
        nameEl.textContent = file.name;
        nameEl.hidden = false;
        remove.hidden = false;
    }

    input.addEventListener('change', function () { show(input.files && input.files[0]); });

    ['dragenter', 'dragover'].forEach(function (evt) {
        drop.addEventListener(evt, function (e) { e.preventDefault(); drop.classList.add('is-drag'); });
    });
    ['dragleave', 'drop'].forEach(function (evt) {
        drop.addEventListener(evt, function (e) { e.preventDefault(); drop.classList.remove('is-drag'); });
    });
    drop.addEventListener('drop', function (e) {
        var file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
        if (!file) return;
        var dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        show(file);
    });

    remove.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); reset(); });

    form.addEventListener('submit', function () {
        submit.disabled = true;
        submit.textContent = 'Submitting…';
    });
})();
</script>
@endsection
