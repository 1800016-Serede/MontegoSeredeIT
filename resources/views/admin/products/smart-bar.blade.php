<?php $page="admin-marketplace-products";?>
@extends('backend.layouts.app')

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
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6">Smart Bar Configuration</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info mb-3">
                                <strong>Smart Bar</strong>
                                <p>Configure smart recommendations and featured products display.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6"><strong>Smart Bar Settings</strong></h5>
                        </div>
                        <div class="card-body">
                            <form class="form-horizontal" method="POST">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Enable Smart Bar</label>
                                    <div class="col-sm-9">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="enableSmartBar" name="enabled" checked>
                                            <label class="custom-control-label" for="enableSmartBar"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Display Mode</label>
                                    <div class="col-sm-9">
                                        <select name="display_mode" class="form-control">
                                            <option value="slider">Slider</option>
                                            <option value="grid">Grid</option>
                                            <option value="list">List</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-info">Save Settings</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection





