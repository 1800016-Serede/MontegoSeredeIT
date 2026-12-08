@extends('backend.layouts.app')

@section('content')
@include('admin.products.products.index', [
    'product_types' => ['All Products', 'Inhouse Products', 'Seller Products', 'Drafts'],
    'seller_type'   => 'admin',
    'source'        => 'all',
    'brand_id'      => null,
    'category_id'   => null,
])
@endsection
