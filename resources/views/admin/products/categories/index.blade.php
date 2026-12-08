@extends('layout.mainlayout')

@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Product categories</h4>
                    <p class="fs-14 text-gray-6 mb-0">Every category a marketplace product can be filed under.</p>
                </div>
                <a href="{{ url('admin/product-categories/create') }}" class="btn btn-primary">
                    <i class="isax isax-add me-1"></i> New category
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Parent</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="fw-medium">{{ $category->name }}</td>
                                        <td class="text-gray-6">{{ $category->slug }}</td>
                                        <td class="text-gray-6">
                                            {{ optional($categories->firstWhere('id', $category->parent_id))->name ?? '—' }}
                                        </td>
                                        <td>
                                            @if ($category->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Hidden</span>
                                            @endif
                                        </td>
                                        <td class="text-gray-6">{{ optional($category->created_at)->format('d M Y') ?? '—' }}</td>
                                        <td class="text-end">
                                            <a href="{{ url('admin/product-categories/' . $category->id . '/edit') }}"
                                               class="btn btn-sm btn-light">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <h6 class="mb-1">No categories yet</h6>
                                            <p class="fs-14 text-gray-6 mb-0">Create your first product category to get started.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if (method_exists($categories, 'links'))
                    <div class="card-footer bg-white">{{ $categories->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
