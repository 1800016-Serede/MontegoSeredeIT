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
                            <h5 class="mb-0 h6">Product Bulk Upload</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info mb-3">
                                <strong>Step 1:</strong>
                                <p>1. Download the skeleton file and fill it with proper data.</p>
                                <p>2. You can download the example file to understand how the data must be filled.</p>
                                <p>3. Once you have downloaded and filled the skeleton file, upload it in the form below and submit.</p>
                                <p>4. After uploading products you need to edit them and set product's images and choices.</p>
                            </div>
                            <div class="mb-3">
                                <a href="{{ url('download/product_bulk_demo.xlsx') }}" download><button class="btn btn-info">Download CSV</button></a>
                            </div>
                            <div class="alert alert-info mb-3">
                                <strong>Step 2:</strong>
                                <p>1. Category and Brand should be in numerical id.</p>
                                <p>2. You can download the pdf to get Category and Brand id.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6"><strong>Upload Product File</strong></h5>
                        </div>
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('admin.marketplace.products.bulk-import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group row">
                                    <div class="col-sm-9">
                                        <input type="file" name="bulk_file" class="form-control" required accept=".xlsx,.xls,.csv">
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-info">Upload File</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection





