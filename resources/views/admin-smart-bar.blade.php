@extends('layouts.app')

@section('title', 'Smart Bar')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Smart Bar</h3>
                </div>
                <div class="card-body">
                    @include('admin.products.smart-bar')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
