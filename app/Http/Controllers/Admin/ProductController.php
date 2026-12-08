<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Note;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductStock;
use App\Models\ProductTax;
use App\Models\ProductTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $product_types = ['All Products', 'Inhouse Products', 'Seller Products', 'Drafts'];
        $seller_type   = 'admin';
        $source        = 'all';
        $brand_id      = $request->brand_id ?? null;
        $category_id   = $request->category_id ?? null;

        // The list used to be loaded through an AJAX partial that referenced
        // routes which do not exist in this application, so the table stayed
        // empty. Query it here and render it with the page.
        $query = Product::query();

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->get('brand_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        switch ($request->get('status')) {
            case 'published':
                $query->where('published', 1);
                break;
            case 'draft':
                $query->where(function ($q) { $q->where('published', 0)->orWhereNull('published'); });
                break;
            case 'featured':
                $query->where('is_featured', 1);
                break;
            case 'digital':
                $query->where('digital', 1);
                break;
        }

        $products = $query->latest('id')->paginate(20)->withQueryString();

        return view('admin.products.products.index', compact(
            'product_types', 'seller_type', 'source', 'brand_id', 'category_id', 'products'
        ));
    }

    public function filter(Request $request)
    {
        $products = Product::query();

        if ($request->product_type === 'drafts') {
            $products->where('draft', 1);
        } else {
            $products->where('draft', 0);
            if ($request->seller_type === 'admin')  $products->where('added_by', 'admin');
            if ($request->seller_type === 'seller') $products->where('added_by', 'seller');
            if ($request->product_type === 'digital_products')  $products->where('digital', 1);
            if ($request->product_type === 'physical_products') $products->where('digital', 0);
        }

        if ($request->search) {
            $s = $request->search;
            $products->where(fn($q) => $q->where('name', 'like', "%{$s}%")
                ->orWhereHas('stocks', fn($sq) => $sq->where('sku', 'like', "%{$s}%")));
        }

        if ($request->type) {
            [$col, $dir] = explode(',', $request->type);
            $products->orderBy($col, $dir);
        } else {
            $products->orderBy('created_at', 'desc');
        }

        $filters = $request->selected_filter ?? [];
        if (in_array('low-stock', $filters))   $products->where('current_stock', '<=', 5);
        if (in_array('all-discount', $filters)) $products->where('discount', '>', 0);
        if (in_array('all-publish', $filters))  $products->where('published', 1);
        if (in_array('refundable', $filters))   $products->where('refundable', 1);
        if ($request->brand_id)    $products->where('brand_id', $request->brand_id);
        if ($request->category_id) $products->whereHas('categories', fn($q) => $q->where('categories.id', $request->category_id));

        $products     = $products->paginate(15);
        $type         = $request->seller_type;
        $ptoduct_type = $request->product_type;
        $col_name     = null;
        $query        = null;
        $sort_search  = $request->search;
        $source       = $request->source ?? '';

        $view = view('admin.products.products.products_table',
            compact('products', 'type', 'col_name', 'query', 'sort_search', 'ptoduct_type', 'source')
        )->render();

        return response()->json(['html' => $view]);
    }

    public function create()
    {
        $categories = Category::where('parent_id', 0)->with('childrenCategories')->get();
        return view('admin.products.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $product = $this->saveProduct(new Product, $request);

        ProductTranslation::create([
            'product_id'  => $product->id,
            'lang'        => config('app.locale', 'en'),
            'name'        => $request->name,
            'unit'        => $request->unit,
            'description' => $request->description,
        ]);

        $this->syncCategories($product, $request);
        $this->syncStocks($product, $request);
        $this->syncTaxes($product, $request);

        return response()->json([
            'success'  => true,
            'message'  => translate('Product has been inserted successfully'),
            'redirect' => route('products.all'),
        ]);
    }

    public function storeAsDraft(Request $request)
    {
        $product = $request->id ? (Product::find($request->id) ?? new Product) : new Product;

        $this->saveProduct($product, $request, draft: true);

        ProductTranslation::updateOrCreate(
            ['product_id' => $product->id, 'lang' => config('app.locale', 'en')],
            ['name' => $request->name ?? 'Draft Product', 'unit' => $request->unit, 'description' => $request->description]
        );

        $this->syncCategories($product, $request);
        $this->syncStocks($product, $request);

        return response()->json([
            'success'    => true,
            'product_id' => $product->id,
            'message'    => translate('Draft saved successfully'),
        ]);
    }

    public function edit(Request $request, $id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::where('parent_id', 0)->with('childrenCategories')->get();
        $lang       = $request->lang ?? config('app.locale', 'en');
        $type       = 'In House';
        $source     = $request->source ?? 'in-house';
        return view('admin.products.products.edit', compact('product', 'categories', 'lang', 'type', 'source'));
    }

    public function update(Request $request, Product $product)
    {
        $this->saveProduct($product, $request);

        ProductTranslation::updateOrCreate(
            ['product_id' => $product->id, 'lang' => $request->lang ?? config('app.locale', 'en')],
            ['name' => $request->name, 'unit' => $request->unit, 'description' => $request->description]
        );

        $this->syncCategories($product, $request);
        $product->stocks()->delete();
        $this->syncStocks($product, $request);
        $product->taxes()->delete();
        $this->syncTaxes($product, $request);

        return response()->json([
            'success'  => true,
            'message'  => translate('Product has been updated successfully'),
            'redirect' => route('products.all'),
        ]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->product_translations()->delete();
        $product->categories()->detach();
        $product->stocks()->delete();
        $product->taxes()->delete();
        Product::destroy($id);
        return 1;
    }

    public function bulkDelete(Request $request)
    {
        foreach ($request->id ?? [] as $id) $this->destroy($id);
        return 1;
    }

    public function updatePublished(Request $request)
    {
        Product::findOrFail($request->id)->update(['published' => $request->status]);
        return 1;
    }

    public function updateFeatured(Request $request)
    {
        Product::findOrFail($request->id)->update(['featured' => $request->status]);
        return 1;
    }

    public function updateTodaysDeal(Request $request)
    {
        Product::findOrFail($request->id)->update(['todays_deal' => $request->status]);
        return 1;
    }

    public function updateApproved(Request $request)
    {
        Product::findOrFail($request->id)->update(['approved' => $request->approved]);
        return 1;
    }

    public function bulkPublish(Request $request)
    {
        foreach ($request->id ?? [] as $id) Product::where('id', $id)->update(['published' => 1]);
        return 1;
    }

    public function bulkFeatured(Request $request)
    {
        foreach ($request->id ?? [] as $id) Product::where('id', $id)->update(['featured' => 1]);
        return 1;
    }

    public function bulkTodaysDeal(Request $request)
    {
        foreach ($request->id ?? [] as $id) Product::where('id', $id)->update(['todays_deal' => 1]);
        return 1;
    }

    public function skuCombination(Request $request)
    {
        $combinations  = $this->buildCombinations($request);
        $unit_price    = $request->unit_price;
        $colors_active = $request->has('colors_active') ? 1 : 0;
        $product_name  = $request->name;
        return view('admin.products.products.sku_combinations', compact('combinations', 'unit_price', 'colors_active', 'product_name'));
    }

    public function skuCombinationEdit(Request $request)
    {
        $product       = Product::findOrFail($request->id);
        $combinations  = $this->buildCombinations($request);
        $unit_price    = $request->unit_price;
        $colors_active = $request->has('colors_active') ? 1 : 0;
        $product_name  = $request->name;
        return view('admin.products.products.sku_combinations_edit', compact('combinations', 'unit_price', 'colors_active', 'product_name', 'product'));
    }

    public function addMoreChoiceOption(Request $request)
    {
        $html = '';
        foreach (AttributeValue::where('attribute_id', $request->attribute_id)->get() as $row) {
            $html .= '<option value="' . $row->value . '">' . $row->value . '</option>';
        }
        echo json_encode($html);
    }

    public function productSearch(Request $request)
    {
        $products = Product::where('name', 'like', '%' . $request->search_key . '%')->take(20)->get();
        return view('partials.product.product_search', compact('products'));
    }

    public function productsSearch(Request $request)
    {
        $products      = Product::where('name', 'like', '%' . $request->search_key . '%')->take(20)->get();
        $single_select = $request->single_select ?? 0;
        return view('partials.product.products_search', compact('products', 'single_select'));
    }

    public function getSelectedProducts(Request $request)
    {
        $products = Product::whereIn('id', $request->product_ids ?? [])->get();
        return view('partials.product.frequently_bought_selected_product', compact('products'));
    }

    public function createNote()
    {
        return view('admin.products.notes.create');
    }

    public function getNotes(Request $request)
    {
        $notes = Note::where('note_type', $request->note_type)->get();
        return view('partials.product.notes_list', compact('notes'));
    }

    public function stockShow($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.products.show_stock', compact('product'));
    }

    public function bulkStockUpdate(Request $request)
    {
        foreach ($request->stocks ?? [] as $stock_id => $qty) {
            $stock = is_numeric($stock_id) ? ProductStock::find($stock_id) : null;
            if (!$stock) {
                $stock = new ProductStock;
                $stock->product_id = $request->product_id;
                $stock->variant    = '';
                $stock->sku        = null;
                $stock->price      = optional(Product::find($request->product_id))->unit_price ?? 0;
            }
            $stock->qty = $qty;
            $stock->save();
        }
        return 1;
    }

    public function checkRefundableCategory(Request $request)
    {
        $category = Category::find($request->category_id);
        return response()->json([
            'status'        => 'success',
            'is_refundable' => $category ? (bool)($category->refundable ?? false) : false,
        ]);
    }

    public function duplicate(Request $request, $id)
    {
        $original      = Product::findOrFail($id);
        $new           = $original->replicate();
        $new->slug     = ($original->slug ?? Str::slug($original->name)) . '-copy-' . Str::random(4);
        $new->save();

        foreach ($original->stocks as $stock) {
            $s = $stock->replicate();
            $s->product_id = $new->id;
            $s->save();
        }
        foreach ($original->categories as $cat) {
            ProductCategory::create(['product_id' => $new->id, 'category_id' => $cat->id]);
        }

        return response()->json([
            'success'  => true,
            'message'  => translate('Product copied successfully'),
            'redirect' => route('products.admin.edit', ['id' => $new->id, 'lang' => config('app.locale', 'en')]),
        ]);
    }

    public function generateWithAI(Request $request)
    {
        return response()->json(['success' => false, 'message' => 'AI not configured']);
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function saveProduct(Product $product, Request $request, bool $draft = false): Product
    {
        $product->fill([
            'name'                            => $request->name ?? 'Draft Product',
            'description'                     => $request->description,
            'added_by'                        => 'admin',
            'user_id'                         => auth()->id(),
            'category_id'                     => $request->category_id,
            'brand_id'                        => $request->brand_id,
            'unit'                            => $request->unit,
            'weight'                          => $request->weight ?? 0,
            'min_qty'                         => $request->min_qty ?? 1,
            'tags'                            => $request->tags ? json_encode($request->tags) : null,
            'thumbnail_img'                   => $request->thumbnail_img,
            'photos'                          => $request->photos,
            'unit_price'                      => $request->unit_price ?? 0,
            'purchase_price'                  => 0,
            'discount'                        => $request->discount ?? 0,
            'discount_type'                   => $request->discount_type ?? 'percent',
            'current_stock'                   => $request->current_stock ?? 0,
            'sku'                             => $request->sku,
            'barcode'                         => $request->barcode,
            'published'                       => $draft ? 0 : ($request->has('published') ? 1 : 0),
            'featured'                        => $request->has('featured') ? 1 : 0,
            'todays_deal'                     => $request->has('todays_deal') ? 1 : 0,
            'draft'                           => $draft ? 1 : 0,
            'slug'                            => $request->slug ?? Str::slug($request->name ?? 'product') . '-' . Str::random(6),
            'meta_title'                      => $request->meta_title,
            'meta_description'                => $request->meta_description,
            'meta_img'                        => $request->meta_img,
            'cash_on_delivery'                => $request->has('cash_on_delivery') ? 1 : 0,
            'is_quantity_multiplied'          => $request->has('is_quantity_multiplied') ? 1 : 0,
            'shipping_type'                   => $request->shipping_type ?? 'free',
            'shipping_cost'                   => $request->flat_shipping_cost ?? 0,
            'est_shipping_days'               => $request->est_shipping_days,
            'stock_visibility_state'          => $request->stock_visibility_state ?? 'quantity',
            'low_stock_quantity'              => $request->low_stock_quantity ?? 0,
            'low_stock_quantity_warning'      => $request->has('low_stock_quantity_warning') ? 1 : 0,
            'refundable'                      => $request->has('refundable') ? 1 : 0,
            'has_warranty'                    => $request->has('has_warranty') ? 1 : 0,
            'warranty_id'                     => $request->warranty_id,
            'warranty_note_id'                => $request->warranty_note_id,
            'refund_note_id'                  => $request->refund_note_id,
            'shipping_note_id'                => $request->shipping_note_id,
            'delivery_note_id'                => $request->delivery_note_id,
            'external_link'                   => $request->external_link,
            'external_link_btn'               => $request->external_link_btn,
            'frequently_bought_selection_type' => $request->frequently_bought_selection_type ?? 'product',
            'approved'                        => 1,
        ]);

        if ($request->date_range) {
            [$start, $end] = array_pad(explode(' to ', $request->date_range), 2, null);
            $product->discount_start_date = $start ? strtotime(trim($start)) : null;
            $product->discount_end_date   = $end   ? strtotime(trim($end))   : null;
        }

        $product->save();
        return $product;
    }

    private function syncCategories(Product $product, Request $request): void
    {
        if ($request->category_ids) {
            $product->categories()->sync($request->category_ids);
        }
    }

    private function syncStocks(Product $product, Request $request): void
    {
        if (!$request->choice_no && !$request->has('colors_active')) {
            ProductStock::updateOrCreate(
                ['product_id' => $product->id, 'variant' => ''],
                ['qty' => $request->current_stock ?? 0, 'price' => $request->unit_price ?? 0, 'sku' => $request->sku]
            );
        }
    }

    private function syncTaxes(Product $product, Request $request): void
    {
        if ($request->tax_id) {
            foreach ($request->tax_id as $k => $tax_id) {
                ProductTax::updateOrCreate(
                    ['product_id' => $product->id, 'tax_id' => $tax_id],
                    ['tax' => $request->tax[$k] ?? 0, 'tax_type' => $request->tax_type[$k] ?? 'percent']
                );
            }
        }
    }

    private function buildCombinations(Request $request): array
    {
        $options = [];
        if ($request->has('colors_active') && $request->has('colors') && count((array)$request->colors) > 0) {
            $options[] = $request->colors;
        }
        foreach ($request->choice_no ?? [] as $no) {
            $key = 'choice_options_' . $no;
            if (isset($request[$key])) $options[] = $request[$key];
        }
        if (empty($options)) return [];

        $result = [[]];
        foreach ($options as $option) {
            $tmp = [];
            foreach ($result as $existing) {
                foreach ($option as $item) {
                    $tmp[] = array_merge($existing, [$item]);
                }
            }
            $result = $tmp;
        }
        return $result;
    }
}
