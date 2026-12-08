@extends('backend.layouts.app')
@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{Color Information}}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('colors.store') }}" method="POST" id="aizSubmitForm">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="name">{{ "Name" }}</label>
                        <input type="text" placeholder="{{ "Name" }}" id="name" name="name"
                            class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="name">{{ Color Code }}</label>
                        <input type="text" placeholder="{{ Color Code }}" id="code" name="code"
                            class="form-control" value="{{ old('code') }}" required>
                    </div>
                    <div class="form-group mb-3 text-right">
                        <button type="submit" class="btn btn-primary">{{ Save }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection








