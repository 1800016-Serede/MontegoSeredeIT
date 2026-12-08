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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-1">Awards</h4>
                            <p class="text-muted mb-0">Nomination categories, ballots and paid voting.</p>
                        </div>
                        <a href="{{ route('events.index') }}" target="_blank" class="btn btn-outline-secondary">
                            <i class="fas fa-eye"></i> View events
                        </a>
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

                    <!-- Category form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">{{ $editing ? 'Edit category: ' . $editing->name : 'Add an award category' }}</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST"
                                  action="{{ $editing
                                      ? route('admin.awards.categories.update', $editing->id)
                                      : route('admin.awards.categories.store') }}">
                                @csrf
                                @if($editing)
                                    @method('PUT')
                                @endif

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Event <span class="text-danger">*</span></label>
                                        <select name="event_id" class="form-select" required>
                                            <option value="">Select an event</option>
                                            @foreach($events as $event)
                                                <option value="{{ $event->id }}"
                                                    @selected(old('event_id', $editing->event_id ?? request('event_id')) == $event->id)>
                                                    {{ $event->name }}
                                                    @if($event->start_date) ({{ $event->start_date->format('M Y') }}) @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Category name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" required maxlength="150"
                                               value="{{ old('name', $editing->name ?? '') }}"
                                               placeholder="Best Travel Agency">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" rows="2" class="form-control" maxlength="2000">{{ old('description', $editing->description ?? '') }}</textarea>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Nominations open</label>
                                        <input type="datetime-local" name="nominations_open_at" class="form-control"
                                               value="{{ old('nominations_open_at', optional($editing->nominations_open_at ?? null)->format('Y-m-d\TH:i')) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Nominations close</label>
                                        <input type="datetime-local" name="nominations_close_at" class="form-control"
                                               value="{{ old('nominations_close_at', optional($editing->nominations_close_at ?? null)->format('Y-m-d\TH:i')) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Voting open</label>
                                        <input type="datetime-local" name="voting_open_at" class="form-control"
                                               value="{{ old('voting_open_at', optional($editing->voting_open_at ?? null)->format('Y-m-d\TH:i')) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Voting close</label>
                                        <input type="datetime-local" name="voting_close_at" class="form-control"
                                               value="{{ old('voting_close_at', optional($editing->voting_close_at ?? null)->format('Y-m-d\TH:i')) }}">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Nomination fee</label>
                                        <input type="number" name="nomination_fee" step="0.01" min="0" class="form-control"
                                               value="{{ old('nomination_fee', $editing->nomination_fee ?? 0) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Price per vote</label>
                                        <input type="number" name="vote_price" step="0.01" min="0" class="form-control"
                                               value="{{ old('vote_price', $editing->vote_price ?? 0) }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Currency</label>
                                        <input type="text" name="currency" class="form-control text-uppercase" size="3"
                                               minlength="3" maxlength="3" required
                                               value="{{ old('currency', $editing->currency ?? 'KES') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Min votes</label>
                                        <input type="number" name="min_votes_per_order" min="1" class="form-control"
                                               value="{{ old('min_votes_per_order', $editing->min_votes_per_order ?? 1) }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Max votes</label>
                                        <input type="number" name="max_votes_per_order" min="1" class="form-control"
                                               value="{{ old('max_votes_per_order', $editing->max_votes_per_order ?? 100) }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Free votes per email / day</label>
                                        <input type="number" name="free_votes_per_email_per_day" min="0" class="form-control"
                                               value="{{ old('free_votes_per_email_per_day', $editing->free_votes_per_email_per_day ?? 1) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Sort order</label>
                                        <input type="number" name="sort_order" min="0" class="form-control"
                                               value="{{ old('sort_order', $editing->sort_order ?? 0) }}">
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end gap-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="require_approval" value="1"
                                                   id="require_approval" @checked(old('require_approval', $editing->require_approval ?? true))>
                                            <label class="form-check-label" for="require_approval">Approve nominees</label>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                   id="is_active" @checked(old('is_active', $editing->is_active ?? true))>
                                            <label class="form-check-label" for="is_active">Active</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ $editing ? 'Save changes' : 'Create category' }}
                                    </button>
                                    @if($editing)
                                        <a href="{{ route('admin.awards.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Categories table -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Event</th>
                                            <th>Nominees</th>
                                            <th>Votes</th>
                                            <th>Price / vote</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $category)
                                            <tr>
                                                <td>
                                                    <strong>{{ $category->name }}</strong>
                                                    <div class="text-muted small">{{ $category->slug }}</div>
                                                </td>
                                                <td class="small">{{ $category->event?->name }}</td>
                                                <td class="small">
                                                    {{ $category->approved_count }} approved
                                                    <span class="text-muted">/ {{ $category->nominees_count }}</span>
                                                </td>
                                                <td class="small">
                                                    {{ number_format((int) $category->nominees()->sum('votes_count')) }}
                                                </td>
                                                <td class="small">
                                                    @if($category->is_free_voting)
                                                        Free
                                                    @else
                                                        {{ $category->currency }} {{ number_format((float) $category->vote_price, 0) }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($category->is_active)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Hidden</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.awards.nominees', $category->id) }}"
                                                       class="btn btn-sm btn-outline-primary">Manage</a>
                                                    <a href="{{ route('admin.awards.index', ['edit' => $category->id]) }}"
                                                       class="btn btn-sm btn-outline-secondary">Edit</a>
                                                    <form method="POST"
                                                          action="{{ route('admin.awards.categories.destroy', $category->id) }}"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Delete this category, its nominees and votes?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    No award categories yet. Create one above.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->
@endsection
