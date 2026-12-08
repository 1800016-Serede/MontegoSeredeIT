<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
:root {
    --aw-accent: #fc4c00;
    --aw-ink:    #14161c;
    --aw-sub:    #5b6270;
    --aw-muted:  #878a99;
    --aw-border: #e9ebf0;
    --aw-bg:     #f8f9fc;
}
body { background: var(--aw-bg); }
.aw-head { background: #10131a; color: #fff; padding: 110px 0 40px; }
.aw-head h1 { font-family: 'Syne', sans-serif; font-weight: 800; font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 6px; }
.aw-head .crumb { font-size: .82rem; color: rgba(255,255,255,.6); margin-bottom: 10px; }
.aw-head .crumb a { color: rgba(255,255,255,.85); text-decoration: none; }
.aw-body { padding: 36px 0 72px; }
.aw-panel { background: #fff; border: 1px solid var(--aw-border); border-radius: 16px; padding: 26px; }
.aw-panel h4 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.1rem; margin-bottom: 4px; }
.aw-panel .sub { color: var(--aw-muted); font-size: .88rem; margin-bottom: 20px; }
.form-label { font-size: .82rem; font-weight: 600; color: var(--aw-sub); }
.btn-aw { background: var(--aw-accent); color: #fff; border: 0; border-radius: 10px; padding: 11px 22px; font-weight: 600; }
.btn-aw:hover { background: #e04300; color: #fff; }
.aw-note { background: #fff8f4; border: 1px solid #ffe0d3; border-radius: 12px; padding: 14px 16px; font-size: .86rem; color: var(--aw-sub); }
</style>

<section class="aw-head">
    <div class="container">
        <div class="crumb">
            <a href="{{ route('events.show', $event) }}">{{ $event->name }}</a>
            &nbsp;/&nbsp;
            <a href="{{ route('awards.category', ['event' => $event->slug, 'category' => $category->slug]) }}">{{ $category->name }}</a>
            &nbsp;/&nbsp; Nominate
        </div>
        <h1>Nominate for {{ $category->name }}</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.7);max-width:640px;">
            Tell us who deserves this award. Nominations are reviewed before they appear on the ballot.
        </p>
    </div>
</section>

<section class="aw-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($category->effectiveNominationsCloseAt())
                    <div class="aw-note mb-3">
                        Nominations close on {{ $category->effectiveNominationsCloseAt()->format('j M Y, H:i') }}.
                        @if($category->requires_nomination_payment)
                            A nomination fee of {{ $category->currency }} {{ number_format((float) $category->nomination_fee, 0) }} applies.
                        @endif
                    </div>
                @endif

                <div class="aw-panel">
                    <h4>Nominee details</h4>
                    <p class="sub">Who are you putting forward?</p>

                    <form method="POST" action="{{ route('awards.nominate.store', ['event' => $event->slug, 'category' => $category->slug]) }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nominee name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Organisation</label>
                                <input type="text" name="organisation" class="form-control" value="{{ old('organisation') }}" maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role / title</label>
                                <input type="text" name="role_title" class="form-control" value="{{ old('role_title') }}" maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Photo URL</label>
                                <input type="text" name="image" class="form-control" value="{{ old('image') }}" maxlength="500">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Why do they deserve it?</label>
                                <textarea name="bio" rows="4" class="form-control" maxlength="1500">{{ old('bio') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nominee email</label>
                                <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email') }}" maxlength="190">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nominee phone</label>
                                <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone') }}" maxlength="30">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h4>Your details</h4>
                        <p class="sub">So we can reach you about this nomination.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your name <span class="text-danger">*</span></label>
                                <input type="text" name="nominator_name" class="form-control" value="{{ old('nominator_name') }}" required maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Your email <span class="text-danger">*</span></label>
                                <input type="email" name="nominator_email" class="form-control" value="{{ old('nominator_email') }}" required maxlength="190">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Your phone <span class="text-danger">*</span></label>
                                <input type="text" name="nominator_phone" class="form-control" value="{{ old('nominator_phone') }}"
                                       placeholder="0712345678" required>
                            </div>

                            @if($category->requires_nomination_payment)
                                <div class="col-md-6">
                                    <label class="form-label">Pay nomination fee with</label>
                                    <select name="payment_method" class="form-select">
                                        <option value="mpesa">M-Pesa</option>
                                        <option value="card">Card</option>
                                    </select>
                                </div>
                            @endif
                        </div>

                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="consent" value="1" id="consent" @checked(old('consent')) required>
                            <label class="form-check-label" for="consent" style="font-size:.86rem;color:var(--aw-sub);">
                                I have permission to nominate this person or business.
                            </label>
                        </div>

                        <button type="submit" class="btn-aw mt-4">
                            {{ $category->requires_nomination_payment
                                ? 'Pay ' . $category->currency . ' ' . number_format((float) $category->nomination_fee, 0) . ' and submit'
                                : 'Submit nomination' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
