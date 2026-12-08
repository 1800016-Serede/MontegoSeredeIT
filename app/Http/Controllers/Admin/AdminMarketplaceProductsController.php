<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductTag;
use App\Models\Attribute;
use App\Models\Deal;
use Illuminate\Http\Request;

class AdminMarketplaceProductsController extends Controller
{
    /**
     * Product Dashboard
     */
    public function dashboard()
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $totalReviews = Product::sum('review_count') ?? 0;
        $totalSales = Product::sum('sales_count') ?? 0;
        
        $stats = [
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'total_reviews' => $totalReviews,
            'total_sales' => $totalSales,
        ];

        return view('admin-marketplace-product-dashboard', $stats);
    }

    /**
     * Show all products
     */
    public function allProducts(Request $request)
    {
        return view('admin.products.products.index', [
            'product_types' => ['All Products', 'Inhouse Products', 'Seller Products', 'Drafts'],
            'seller_type' => 'admin',
            'source' => 'all',
            'brand_id' => null,
            'category_id' => null,
        ]);
    }

    /**
     * Show marketplace products only
     */
    public function marketplaceProducts(Request $request)
    {
        return view('admin.products.products.index', [
            'product_types' => ['All Products', 'Inhouse Products', 'Seller Products', 'Drafts'],
            'seller_type'   => 'seller',
            'source'        => 'seller-all',
            'brand_id'      => null,
            'category_id'   => null,
        ]);
    }

    /**
     * Show in-house products only
     */
    public function inHouseProducts(Request $request)
    {
        return view('admin.products.products.index', [
            'product_types' => ['All Products', 'Inhouse Products', 'Seller Products', 'Drafts'],
            'seller_type'   => 'admin',
            'source'        => 'in-house',
            'brand_id'      => null,
            'category_id'   => null,
        ]);
    }

    /**
     * Create new product
     */
    public function create()
    {
        $categories = Category::all();
        $tags = ProductTag::all();
        $attributes = Attribute::all();

        return view('admin.products.products.create', [
            'categories' => $categories,
            'tags' => $tags,
            'attributes' => $attributes,
        ]);
    }

    /**
     * Store product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'is_marketplace' => 'boolean',
            'is_featured' => 'boolean',
            'is_flash_deal' => 'boolean',
            'is_best_seller' => 'boolean',
        ]);

        $product = Product::create($validated);

        // Handle tags
        if ($request->filled('tags')) {
            $product->tags()->attach($request->tags);
        }

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->addMedia($path)->toMediaCollection('products');
            }
        }

        return redirect()->route('admin.marketplace.products.all')
            ->with('success', 'Product created successfully');
    }

    /**
     * Edit product
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $tags = ProductTag::all();
        $lang = request('lang', app()->getLocale());
        $type = request('type', 'physical');
        $source = request('source', 'in-house');

        return view('admin.products.products.edit', [
            'product' => $product,
            'categories' => $categories,
            'tags' => $tags,
            'lang' => $lang,
            'type' => $type,
            'source' => $source,
        ]);
    }

    /**
     * Update product
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'is_marketplace' => 'boolean',
            'is_featured' => 'boolean',
            'is_flash_deal' => 'boolean',
            'is_best_seller' => 'boolean',
        ]);

        $product->update($validated);

        return redirect()->route('admin.marketplace.products.all')
            ->with('success', 'Product updated successfully');
    }

    /**
     * Delete product
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.marketplace.products.all')
            ->with('success', 'Product deleted successfully');
    }

    /**
     * Bulk import products
     */
    public function bulkImport()
    {
        return view('admin-marketplace-bulk-import', [
            'page' => 'admin-marketplace-bulk-import',
        ]);
    }

    /**
     * Handle bulk import
     */
    public function storeBulkImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:5120',
        ]);

        // Parse CSV and create products
        $file = fopen($request->file('file')->path(), 'r');
        $header = fgetcsv($file);
        $count = 0;

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($header, $row);
            
            Product::create([
                'name' => $data['name'] ?? '',
                'sku' => $data['sku'] ?? uniqid(),
                'category_id' => $data['category_id'] ?? 1,
                'description' => $data['description'] ?? '',
                'price' => $data['price'] ?? 0,
                'original_price' => $data['original_price'] ?? null,
                'stock' => $data['stock'] ?? 0,
            ]);
            $count++;
        }

        fclose($file);

        return redirect()->route('admin.marketplace.products.all')
            ->with('success', "$count products imported successfully");
    }

    /**
     * Bulk export products
     */
    public function bulkExport()
    {
        $products = Product::all();

        $filename = 'products_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header("Content-Disposition: attachment; filename=$filename");

        // Write header
        fputcsv($handle, [
            'ID', 'Name', 'SKU', 'Category', 'Price', 'Original Price', 'Stock',
            'Active', 'Marketplace', 'Featured', 'Flash Deal', 'Best Seller'
        ]);

        // Write products
        foreach ($products as $product) {
            fputcsv($handle, [
                $product->id,
                $product->name,
                $product->sku,
                $product->category_id,
                $product->price,
                $product->original_price,
                $product->stock,
                $product->is_active ? 'Yes' : 'No',
                $product->is_marketplace ? 'Yes' : 'No',
                $product->is_featured ? 'Yes' : 'No',
                $product->is_flash_deal ? 'Yes' : 'No',
                $product->is_best_seller ? 'Yes' : 'No',
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Show product reviews
     */
    public function reviews()
    {
        $reviews = Product::with('reviews')->paginate(15);

        return view('admin-marketplace-reviews', [
            'reviews' => $reviews,
            'page' => 'admin-marketplace-reviews',
        ]);
    }

    /**
     * Show inventory management
     */
    public function inventory(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Low stock filter
        if ($request->get('filter') == 'low_stock') {
            $query->where('stock', '<', 10);
        }

        $products = $query->paginate(15);

        return view('admin-marketplace-inventory', [
            'products' => $products,
            'page' => 'admin-marketplace-inventory',
        ]);
    }

    /**
     * Update inventory
     */
    public function updateInventory(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Inventory updated successfully'
        ]);
    }
}
