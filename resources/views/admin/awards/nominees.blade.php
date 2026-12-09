<?php $page = "admin-awards"; ?>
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
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4 class="mb-1">{{ $category->name }}</h4>
                            <p class="text-muted mb-0">
                                {{ $category->event?->name }} &middot; nominations {{ $category->nominationsOpen() ? 'open' : 'closed' }}
                                &middot; voting {{ $category->votingOpen() ? 'open' : 'closed' }}
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.awards.votes.export', $category->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-file-export"></i> Export votes
                            </a>
                            <a href="{{ route('admin.awards.index', ['event_id' => $category->event_id]) }}"
                               class="btn btn-outline-secondary">Back</a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Nominees</div>
                                <div class="h4 mb-0">{{ $stats['total'] }}</div>
                            </div></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Pending</div>
                                <div class="h4 mb-0">{{ $stats['pending'] }}</div>
                            </div></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Votes cast</div>
                                <div class="h4 mb-0">{{ number_format($stats['votes']) }}</div>
                            </div></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Vote revenue</div>
                                <div class="h4 mb-0">{{ $category->currency }} {{ number_format($stats['revenue'], 0) }}</div>
                            </div></div>
                        </div>
                    </div>

                    <!-- Add a nominee by hand (shortlist, walk-in entry) -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Add a nominee</h6>
                            <small class="text-muted">Added nominees are approved straight away and appear on the ballot.</small>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.awards.nominees.store', $category->id) }}"
                                  enctype="multipart/form-data" class="row g-3">
                                @csrf
                                <div class="col-md-4">
                                    <label class="form-label">Name *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Organisation</label>
                                    <input type="text" name="organisation" class="form-control" value="{{ old('organisation') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Role / title</label>
                                    <input type="text" name="role_title" class="form-control" value="{{ old('role_title') }}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Bio</label>
                                    <textarea name="bio" class="form-control" rows="2" maxlength="2000">{{ old('bio') }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Photo <small class="text-muted">(max 4MB)</small></label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Add nominee
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Nominees -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Nominees</h6>
                            <div class="btn-group btn-group-sm">
                                @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                                    <a href="{{ route('admin.awards.nominees', ['category' => $category->id, 'status' => $key]) }}"
                                       class="btn btn-outline-secondary {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Nominee</th>
                                            <th>Nominated by</th>
                                            <th>Votes</th>
                                            <th>Fee</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($nominees as $nominee)
                                            <tr>
                                                <td>
                                                    <strong>{{ $nominee->name }}</strong>
                                                    @if($nominee->organisation)
                                                        <div class="text-muted small">{{ $nominee->organisation }}</div>
                                                    @endif
                                                    @if($nominee->bio)
                                                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($nominee->bio, 90) }}</div>
                                                    @endif
                                                </td>
                                                <td class="small">
                                                    {{ $nominee->nominator_name ?: '—' }}
                                                    @if($nominee->nominator_email)
                                                        <div class="text-muted">{{ $nominee->nominator_email }}</div>
                                                    @endif
                                                </td>
                                                <td class="fw-semibold">{{ number_format($nominee->votes_count) }}</td>
                                                <td class="small">
                                                    @if((float) $category->nomination_fee <= 0)
                                                        <span class="text-muted">No fee</span>
                                                    @elseif($nominee->is_paid)
                                                        <span class="badge bg-success">Paid</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">{{ ucfirst($nominee->payment_status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @switch($nominee->status)
                                                        @case('approved')
                                                            <span class="badge bg-success">Approved</span>
                                                            @break
                                                        @case('rejected')
                                                            <span class="badge bg-danger">Rejected</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                    @endswitch
                                                </td>
                                                <td class="text-end">
                                                    @if($nominee->status !== 'approved')
                                                        <form method="POST" action="{{ route('admin.awards.nominees.approve', $nominee->id) }}" class="d-inline">
                                                            @csrf
                                                            <button class="btn btn-sm btn-outline-success" type="submit">Approve</button>
                                                        </form>
                                                    @endif
                                                    @if($nominee->status !== 'rejected')
                                                        <form method="POST" action="{{ route('admin.awards.nominees.reject', $nominee->id) }}" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="reason" value="Rejected by admin">
                                                            <button class="btn btn-sm btn-outline-warning" type="submit">Reject</button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('admin.awards.nominees.destroy', $nominee->id) }}"
                                                          class="d-inline" onsubmit="return confirm('Remove {{ $nominee->name }} from the ballot?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">No nominees in this view.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">{{ $nominees->links() }}</div>
                        </div>
                    </div>

                    <!-- Vote bundles -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Vote bundles</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                Bundles replace per-vote pricing on the ballot. With no bundles, voters buy
                                {{ $category->currency }} {{ number_format((float) $category->vote_price, 0) }} per vote.
                            </p>

                            @if($packages->isNotEmpty())
                                <div class="table-responsive mb-3">
                                    <table class="table table-sm align-middle">
                                        <thead>
                                            <tr><th>Name</th><th>Votes</th><th>Price</th><th>Per vote</th><th></th></tr>
                                        </thead>
                                        <tbody>
                                            @foreach($packages as $package)
                                                <tr>
                                                    <td>{{ $package->name }}</td>
                                                    <td>{{ $package->votes }}</td>
                                                    <td>{{ $package->currency }} {{ number_format((float) $package->price, 0) }}</td>
                                                    <td>{{ $package->currency }} {{ number_format($package->unit_price, 2) }}</td>
                                                    <td class="text-end">
                                                        <form method="POST" action="{{ route('admin.awards.packages.destroy', $package->id) }}"
                                                              onsubmit="return confirm('Remove this bundle?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.awards.packages.store', $category->id) }}" class="row g-2">
                                @csrf
                                <div class="col-md-4">
                                    <input type="text" name="name" class="form-control" placeholder="Bundle name (e.g. 10 votes)" required maxlength="120">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="votes" class="form-control" placeholder="Votes" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="price" step="0.01" min="0" class="form-control" placeholder="Price" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="sort_order" min="0" class="form-control" placeholder="Order">
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-primary w-100" type="submit">Add</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Recent votes -->
                    <style>
                        .vc-card { border: 1px solid #e6e9ef; border-radius: 16px; overflow: hidden; }
                        .vc-head {
                            display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-start;
                            justify-content: space-between; padding: 18px 20px 14px;
                        }
                        .vc-head h6 { margin: 0 0 3px; font-weight: 700; }
                        .vc-sub { margin: 0; font-size: .8rem; color: #7b8794; }
                        .vc-sub b { color: #1d2939; }
                        .vc-tools { display: flex; gap: 8px; align-items: center; }
                        .vc-search { position: relative; }
                        .vc-search i {
                            position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
                            color: #9aa4b2; font-size: .9rem;
                        }
                        .vc-search input {
                            border: 1px solid #e2e6ee; border-radius: 10px; padding: 9px 12px 9px 32px;
                            font-size: .84rem; min-width: 240px; background: #fff;
                        }
                        .vc-search input:focus { outline: 0; border-color: #0f9d58; box-shadow: 0 0 0 3px rgba(15,157,88,.1); }
                        .vc-chips { display: flex; flex-wrap: wrap; gap: 8px; padding: 0 20px 14px; }
                        .vc-chip {
                            display: inline-flex; align-items: center; gap: 7px;
                            border: 1px solid #e6e9ef; border-radius: 50px; padding: 6px 12px;
                            font-size: .8rem; font-weight: 600; color: #5b6673; text-decoration: none;
                            background: #fff;
                        }
                        .vc-chip span {
                            background: #f1f3f7; color: #5b6673; border-radius: 50px;
                            padding: 1px 7px; font-size: .72rem;
                        }
                        .vc-chip:hover { border-color: #cfd6e2; color: #1d2939; }
                        .vc-chip.is-on { background: #0f1b16; border-color: #0f1b16; color: #fff; }
                        .vc-chip.is-on span { background: rgba(255,255,255,.16); color: #fff; }

                        .vc-table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 940px; }
                        .vc-table thead th {
                            background: #f8fafc; border-top: 1px solid #eef1f6; border-bottom: 1px solid #eef1f6;
                            padding: 11px 14px; font-size: .68rem; letter-spacing: .8px;
                            text-transform: uppercase; color: #7b8794; font-weight: 700; white-space: nowrap;
                            text-align: left;
                        }
                        .vc-table thead th.vc-num, .vc-table td.vc-num { text-align: center; }
                        .vc-table tbody td {
                            padding: 13px 14px; border-bottom: 1px solid #f1f4f8; vertical-align: middle;
                            font-size: .86rem; color: #1d2939;
                        }
                        .vc-table tbody tr:hover td { background: #fbfcfe; }
                        .vc-table tbody tr.is-flagged td { background: #fff7f6; }
                        .vc-table tbody tr.is-flagged:hover td { background: #fff1ef; }
                        .vc-who { display: flex; align-items: center; gap: 10px; min-width: 0; }
                        .vc-av {
                            flex: 0 0 34px; width: 34px; height: 34px; border-radius: 50%;
                            background: #e9f7f0; color: #0b7c44; display: grid; place-items: center;
                            font-weight: 700; font-size: .78rem; letter-spacing: .3px;
                        }
                        .vc-who-t { min-width: 0; }
                        .vc-name { display: block; font-weight: 600; line-height: 1.25; }
                        .vc-mail { display: block; font-size: .74rem; color: #8a94a3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 200px; }
                        .vc-cat {
                            font-size: .8rem; color: #5b6673; display: block; max-width: 190px;
                            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
                        }
                        .vc-count { font-weight: 800; font-size: .95rem; }
                        .vc-ref { display: inline-flex; align-items: center; gap: 6px; }
                        .vc-ref code {
                            background: #f4f6fa; border: 1px solid #e6e9ef; border-radius: 7px;
                            padding: 3px 8px; font-size: .78rem; color: #1d2939; letter-spacing: .2px;
                        }
                        .vc-copy {
                            border: 0; background: transparent; color: #9aa4b2; padding: 2px;
                            line-height: 1; font-size: .85rem;
                        }
                        .vc-copy:hover { color: #0f9d58; }
                        .vc-refsub { display: block; font-size: .7rem; color: #a2abb8; margin-top: 3px; }
                        .vc-phone { font-size: .82rem; color: #1d2939; white-space: nowrap; }
                        .vc-pill {
                            display: inline-flex; align-items: center; gap: 5px;
                            font-size: .72rem; font-weight: 700; padding: 3px 9px; border-radius: 50px;
                            letter-spacing: .2px;
                        }
                        .vc-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
                        .vc-pill.is-paid { background: #e8f7ee; color: #0b7c44; }
                        .vc-pill.is-pending { background: #fff6e5; color: #9a6400; }
                        .vc-pill.is-failed { background: #fdecea; color: #b3261e; }
                        .vc-pill.is-free { background: #eef2ff; color: #3b4cca; }
                        .vc-flagpill {
                            display: inline-block; margin-left: 6px; font-size: .68rem; font-weight: 800;
                            letter-spacing: .5px; text-transform: uppercase; color: #b3261e;
                        }
                        .vc-date { font-size: .78rem; color: #6b7684; white-space: nowrap; }
                        .vc-flagform { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; }
                        .vc-flag {
                            border: 1.5px solid #f0c4c0; background: #fff; color: #b3261e;
                            border-radius: 9px; padding: 5px 14px; font-size: .78rem; font-weight: 700;
                            white-space: nowrap;
                        }
                        .vc-flag:hover { background: #b3261e; border-color: #b3261e; color: #fff; }
                        .vc-flag.is-on { background: #b3261e; border-color: #b3261e; color: #fff; }
                        .vc-why { display: flex; gap: 6px; }
                        .vc-why[hidden] { display: none; }
                        .vc-why input {
                            border: 1px solid #e6e9ef; border-radius: 8px; padding: 5px 9px;
                            font-size: .76rem; width: 150px;
                        }
                        .vc-why-save {
                            border: 0; background: #1d2939; color: #fff; border-radius: 8px;
                            padding: 5px 10px; font-size: .76rem; font-weight: 600;
                        }
                        .vc-reason {
                            display: block; font-size: .72rem; color: #b3261e; margin-top: 3px;
                            max-width: 210px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
                        }
                        .vc-mobdate { display: none; }
                        .vc-empty { text-align: center; padding: 44px 20px; }
                        .vc-empty i { font-size: 1.9rem; color: #c3ccd8; }
                        .vc-empty p { margin: 10px 0 0; color: #7b8794; font-size: .88rem; }
                        .vc-foot { padding: 14px 20px; border-top: 1px solid #f1f4f8; }
                        .vc-scroll { overflow-x: auto; }

                        @media (max-width: 767px) {
                            .vc-tools { width: 100%; }
                            .vc-search { flex: 1; }
                            .vc-search input { min-width: 0; width: 100%; }
                            .vc-scroll { overflow: visible; }
                            .vc-table { min-width: 0; }
                            .vc-table thead { display: none; }
                            .vc-table tbody tr {
                                display: grid; grid-template-columns: 1fr 1fr; gap: 0 6px;
                                border: 1px solid #eef1f6; border-radius: 14px;
                                margin: 0 14px 12px; padding: 8px 4px; background: #fff;
                            }
                            .vc-table tbody tr.is-flagged { border-color: #f6d5d1; }
                            .vc-table tbody td {
                                display: flex; flex-direction: column; align-items: flex-start; gap: 2px;
                                border: 0; padding: 7px 12px; text-align: left;
                            }
                            .vc-table tbody td[data-label="Nominee"],
                            .vc-table tbody td[data-label="Action"] { grid-column: 1 / -1; }
                            .vc-table tbody td[data-label="Action"] { flex-direction: row; justify-content: flex-end; }
                            .vc-table tbody td::before {
                                content: attr(data-label); font-size: .68rem; letter-spacing: .7px;
                                text-transform: uppercase; color: #8a94a3; font-weight: 700; text-align: left;
                            }
                            .vc-table tbody td[data-label="Nominee"] { display: block; text-align: left; padding-bottom: 10px; }
                            .vc-table tbody td[data-label="Nominee"]::before { display: none; }
                            .vc-table tbody td[data-label="Category"],
                            .vc-table tbody td[data-label="Date"] { display: none; }
                            .vc-mail { max-width: none; }
                            .vc-reason { max-width: none; white-space: normal; }
                            .vc-mobdate { display: block; font-size: .72rem; color: #8a94a3; margin-top: 3px; }
                            .vc-empty { grid-column: 1 / -1; }
                            .vc-cat { max-width: none; }
                            .vc-flagform { flex-direction: row; align-items: center; }
                            .vc-why input { width: 130px; }
                            .vc-empty { padding: 32px 16px; }
                        }
                    </style>

                    <div class="card vc-card">
                        <div class="vc-head">
                            <div>
                                <h6>Recent votes</h6>
                                <p class="vc-sub">
                                    <b>{{ number_format($voteStats['confirmed']) }}</b> confirmed &middot;
                                    <b>{{ number_format($voteStats['votes']) }}</b> votes counted &middot;
                                    {{ $category->currency }} <b>{{ number_format($voteStats['revenue']) }}</b> collected
                                    @if($voteStats['flagged'] > 0)
                                        &middot; <span style="color:#b3261e;font-weight:700;">{{ $voteStats['flagged'] }} flagged</span>
                                    @endif
                                </p>
                            </div>
                            <form method="GET" action="{{ route('admin.awards.nominees', $category) }}" class="vc-tools">
                                @if($status !== 'all')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                @endif
                                @if($voteFilter !== 'all')
                                    <input type="hidden" name="votes" value="{{ $voteFilter }}">
                                @endif
                                <div class="vc-search">
                                    <i class="isax isax-search-normal"></i>
                                    <input type="search" name="q" value="{{ $voteSearch }}"
                                           placeholder="Search name, phone or M-Pesa ref">
                                </div>
                                <button type="submit" class="btn btn-sm btn-primary">Search</button>
                                @if($voteSearch !== '')
                                    <a href="{{ route('admin.awards.nominees', array_filter(['category' => $category->id, 'status' => $status !== 'all' ? $status : null, 'votes' => $voteFilter !== 'all' ? $voteFilter : null])) }}"
                                       class="btn btn-sm btn-outline-secondary">Clear</a>
                                @endif
                            </form>
                        </div>

                        <div class="vc-chips">
                            @foreach(['all' => 'All votes', 'confirmed' => 'Confirmed', 'pending' => 'Pending', 'failed' => 'Failed', 'flagged' => 'Flagged'] as $key => $label)
                                <a class="vc-chip {{ $voteFilter === $key ? 'is-on' : '' }}"
                                   href="{{ route('admin.awards.nominees', array_filter([
                                       'category' => $category->id,
                                       'status'   => $status !== 'all' ? $status : null,
                                       'q'        => $voteSearch !== '' ? $voteSearch : null,
                                       'votes'    => $key !== 'all' ? $key : null,
                                   ])) }}">
                                    {{ $label }} <span>{{ number_format($voteStats[$key]) }}</span>
                                </a>
                            @endforeach
                        </div>

                        <div class="vc-scroll">
                        <table class="vc-table">
                            <thead>
                                <tr>
                                    <th>Nominee</th>
                                    <th>Category</th>
                                    <th class="vc-num">Count</th>
                                    <th>M-Pesa ref</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentVotes as $vote)
                                    <tr class="{{ $vote->isFlagged() ? 'is-flagged' : '' }}">
                                        <td data-label="Nominee">
                                            <div class="vc-who">
                                                <span class="vc-av">
                                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($vote->nominee?->name ?: $vote->voter_name ?: 'NA', 0, 2)) }}
                                                </span>
                                                <span class="vc-who-t">
                                                    <span class="vc-name">{{ $vote->nominee?->name ?? 'Removed nominee' }}</span>
                                                    <span class="vc-mail">{{ $vote->voter_email ?: $vote->voter_name }}</span>
                                                    @if($vote->isFlagged() && $vote->flag_reason)
                                                        <span class="vc-reason" title="{{ $vote->flag_reason }}">Flagged: {{ $vote->flag_reason }}</span>
                                                    @endif
                                                    <span class="vc-mobdate">{{ $vote->local_created_at }}</span>
                                                </span>
                                            </div>
                                        </td>
                                        <td data-label="Category">
                                            <span class="vc-cat" title="{{ $vote->category?->name ?? $category->name }}">{{ $vote->category?->name ?? $category->name }}</span>
                                        </td>
                                        <td data-label="Count" class="vc-num">
                                            <span class="vc-count">{{ number_format((int) $vote->votes) }}</span>
                                        </td>
                                        <td data-label="M-Pesa ref">
                                            <span class="vc-ref">
                                                <code>{{ $vote->display_reference }}</code>
                                                <button type="button" class="vc-copy" data-copy="{{ $vote->display_reference }}"
                                                        title="Copy reference"><i class="isax isax-copy"></i></button>
                                            </span>
                                            @if($vote->payment_reference && $vote->display_reference !== $vote->vote_ref)
                                                <span class="vc-refsub">{{ $vote->vote_ref }}</span>
                                            @endif
                                        </td>
                                        <td data-label="Phone">
                                            <span class="vc-phone">{{ $vote->formatted_phone ?: '—' }}</span>
                                        </td>
                                        <td data-label="Status">
                                            @if($vote->payment_method === 'free')
                                                <span class="vc-pill is-free">Free</span>
                                            @elseif($vote->payment_status === 'paid')
                                                <span class="vc-pill is-paid">Confirmed</span>
                                            @elseif($vote->payment_status === 'failed')
                                                <span class="vc-pill is-failed">Failed</span>
                                            @else
                                                <span class="vc-pill is-pending">Pending</span>
                                            @endif
                                            @if($vote->isFlagged())
                                                <span class="vc-flagpill">Flagged</span>
                                            @endif
                                        </td>
                                        <td data-label="Date">
                                            <span class="vc-date">{{ $vote->local_created_at }}</span>
                                        </td>
                                        <td data-label="Action">
                                            <form method="POST" action="{{ route('admin.awards.votes.flag', $vote) }}" class="vc-flagform">
                                                @csrf
                                                <input type="hidden" name="action" value="{{ $vote->isFlagged() ? 'unflag' : 'flag' }}">
                                                <button type="submit"
                                                        class="vc-flag {{ $vote->isFlagged() ? 'is-on' : '' }}"
                                                        data-flag-btn>
                                                    {{ $vote->isFlagged() ? 'Unflag' : 'Flag' }}
                                                </button>
                                                @unless($vote->isFlagged())
                                                    <div class="vc-why" hidden>
                                                        <input type="text" name="reason" maxlength="255"
                                                               placeholder="Why? (optional)">
                                                        <button type="submit" class="vc-why-save">Save</button>
                                                    </div>
                                                @endunless
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div class="vc-empty">
                                                <i class="isax isax-empty-wallet"></i>
                                                <p>
                                                    @if($voteSearch !== '' || $voteFilter !== 'all')
                                                        No votes match that filter yet.
                                                    @else
                                                        No votes yet. They appear here the moment M-Pesa or the card confirms one.
                                                    @endif
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </div>

                        @if($recentVotes->hasPages())
                            <div class="vc-foot">{{ $recentVotes->links() }}</div>
                        @endif
                    </div>

                    <script>
                        (function () {
                            document.querySelectorAll('.vc-copy').forEach(function (btn) {
                                btn.addEventListener('click', function () {
                                    var text = btn.dataset.copy || '';
                                    if (navigator.clipboard) {
                                        navigator.clipboard.writeText(text);
                                    }
                                    btn.innerHTML = '<i class="isax isax-tick-circle"></i>';
                                    setTimeout(function () { btn.innerHTML = '<i class="isax isax-copy"></i>'; }, 1200);
                                });
                            });

                            document.querySelectorAll('[data-flag-btn]').forEach(function (btn) {
                                btn.addEventListener('click', function (e) {
                                    var box = btn.parentElement.querySelector('.vc-why');
                                    if (!box) return;

                                    if (box.hasAttribute('hidden')) {
                                        e.preventDefault();
                                        box.removeAttribute('hidden');
                                        box.querySelector('input')?.focus();
                                    }
                                });
                            });
                        })();
                    </script>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->
@endsection
