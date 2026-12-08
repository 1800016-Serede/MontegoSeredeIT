@extends('layout.mainlayout')

@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Products</h4>
                    <p class="fs-14 text-gray-6 mb-0">{{ number_format($products->total()) }} products in the marketplace catalogue.</p>
                </div>
                <a href="{{ route('admin.marketplace.products.create') }}" class="btn btn-primary">
                    <i class="isax isax-add me-1"></i> Add product
                </a>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ url('admin/products') }}" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fs-13 text-gray-6">Search</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                   placeholder="Name or SKU">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fs-13 text-gray-6">Status</label>
                            <select name="status" class="form-select">
                                @foreach (['' => 'Any status', 'published' => 'Published', 'draft' => 'Draft', 'featured' => 'Featured', 'digital' => 'Digital'] as $value => $label)
                                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ url('admin/products') }}" class="btn btn-light">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ $product->name }}</div>
                                            <div class="fs-12 text-gray-6">
                                                {{ $product->digital ? 'Digital' : 'Physical' }}
                                                @if ($product->is_featured) · Featured @endif
                                            </div>
                                        </td>
                                        <td class="text-gray-6">{{ $product->sku ?: '—' }}</td>
                                        <td>{{ number_format((float) $product->price, 2) }}</td>
                                        <td class="text-gray-6">{{ $product->stock ?? '—' }}</td>
                                        <td>
                                            @if ($product->published)
                                                <span class="badge bg-success">Published</span>
                                            @else
                                                <span class="badge bg-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.marketplace.products.admin.edit', $product->id) }}"
                                               class="btn btn-sm btn-light">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <h6 class="mb-1">No products found</h6>
                                            <p class="fs-14 text-gray-6 mb-0">Adjust the filters or add your first product.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($products->hasPages())
                    <div class="card-footer bg-white">{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
