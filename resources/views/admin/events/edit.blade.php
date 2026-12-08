<?php $page = "admin-events"; $pageTitle = "Edit Event"; ?>
@extends('layout.mainlayout')

@section('content')
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                @include('admin-settings-sidebar')
            </div>
            <div class="col-xl-9 col-lg-8">
                <div class="d-flex align-items-center mb-4 gap-3">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
                    <h4 class="mb-0">Edit: {{ $event->name }}</h4>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif

                <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    @include('admin.events._form', ['event' => $event])
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-bold px-4">Save Changes</button>
                        <a href="{{ route('admin.events.tiers', $event) }}" class="btn btn-outline-warning">Manage Tiers</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
