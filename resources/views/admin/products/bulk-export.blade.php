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
                            <h5 class="mb-0 h6">Product Bulk Export</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info mb-3">
                                <strong>Export Products</strong>
                                <p>Download all or filtered products as a CSV file for bulk editing or backup purposes.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6"><strong>Filter Options</strong></h5>
                        </div>
                        <div class="card-body">
                            <form class="form-horizontal" method="GET">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Product Type</label>
                                    <div class="col-sm-9">
                                        <select name="type" class="form-control">
                                            <option value="">All Products</option>
                                            <option value="in-house">In-house Products</option>
                                            <option value="marketplace">Marketplace Products</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Category</label>
                                    <div class="col-sm-9">
                                        <select name="category" class="form-control">
                                            <option value="">All Categories</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-info">Export to CSV</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection





