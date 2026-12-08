<?php

namespace App\Http\Controllers;

use App\Models\MarketplaceProduct;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    /** Fallback static products when DB is empty */
    private function fallbackProducts(): array
    {
        return [
            ['name'=>'Miles Explorer Backpack 40L','category'=>'backpacks','price'=>79.99,'original_price'=>129.99,'badge'=>'Sale','rating'=>4.8,'review_count'=>214,'is_featured'=>true,'is_flash_deal'=>true,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&q=70'],
            ['name'=>'Milestour Logo Hoodie','category'=>'apparel','price'=>45.00,'original_price'=>null,'badge'=>'New','rating'=>4.9,'review_count'=>156,'is_featured'=>true,'is_flash_deal'=>false,'is_best_seller'=>true,'image_url'=>'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=400&q=70'],
            ['name'=>'RFID Passport Wallet','category'=>'accessories','price'=>24.99,'original_price'=>39.99,'badge'=>'Sale','rating'=>4.7,'review_count'=>312,'is_featured'=>true,'is_flash_deal'=>true,'is_best_seller'=>true,'image_url'=>'https://images.unsplash.com/photo-1606924842584-a5f32c74d76a?w=400&q=70'],
            ['name'=>'Travel Neck Pillow Premium','category'=>'accessories','price'=>19.99,'original_price'=>34.99,'badge'=>'Sale','rating'=>4.6,'review_count'=>89,'is_featured'=>false,'is_flash_deal'=>true,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1586495777744-4e6232bf5d5a?w=400&q=70'],
            ['name'=>'Milestour Cap – Black','category'=>'apparel','price'=>22.00,'original_price'=>null,'badge'=>null,'rating'=>4.5,'review_count'=>67,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400&q=70'],
            ['name'=>'Portable Power Bank 20000mAh','category'=>'tech','price'=>49.99,'original_price'=>69.99,'badge'=>'Sale','rating'=>4.7,'review_count'=>428,'is_featured'=>true,'is_flash_deal'=>true,'is_best_seller'=>true,'image_url'=>'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=400&q=70'],
            ['name'=>'Packing Cubes Set (6pc)','category'=>'accessories','price'=>32.00,'original_price'=>null,'badge'=>'Best Seller','rating'=>4.9,'review_count'=>539,'is_featured'=>true,'is_flash_deal'=>false,'is_best_seller'=>true,'image_url'=>'https://images.unsplash.com/photo-1578574577315-3fbeb0cecdc2?w=400&q=70'],
            ['name'=>'Milestour Tote Bag','category'=>'merch','price'=>18.00,'original_price'=>null,'badge'=>null,'rating'=>4.4,'review_count'=>43,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=400&q=70'],
            ['name'=>'Universal Travel Adapter','category'=>'tech','price'=>28.99,'original_price'=>44.99,'badge'=>'Sale','rating'=>4.8,'review_count'=>201,'is_featured'=>true,'is_flash_deal'=>false,'is_best_seller'=>true,'image_url'=>'https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=400&q=70'],
            ['name'=>'Noise-Cancelling Earbuds','category'=>'tech','price'=>89.99,'original_price'=>139.99,'badge'=>'Hot','rating'=>4.6,'review_count'=>175,'is_featured'=>true,'is_flash_deal'=>true,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=400&q=70'],
            ['name'=>'Luggage Tag Set (4pc)','category'=>'accessories','price'=>12.99,'original_price'=>null,'badge'=>null,'rating'=>4.3,'review_count'=>88,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1534308143481-c55f00be8bd7?w=400&q=70'],
            ['name'=>'Milestour Water Bottle 750ml','category'=>'merch','price'=>29.99,'original_price'=>null,'badge'=>'New','rating'=>4.7,'review_count'=>102,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400&q=70'],
            ['name'=>'Rolling Carry-On Bag','category'=>'backpacks','price'=>119.00,'original_price'=>null,'badge'=>null,'rating'=>4.8,'review_count'=>88,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1547949003-9792a18a2601?w=400&q=70'],
            ['name'=>'Windbreaker Jacket','category'=>'apparel','price'=>89.00,'original_price'=>null,'badge'=>null,'rating'=>4.6,'review_count'=>54,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1605908502724-9093a79a7fca?w=400&q=70'],
            ['name'=>'USB-C Hub 7-in-1','category'=>'tech','price'=>45.00,'original_price'=>65.00,'badge'=>'Sale','rating'=>4.5,'review_count'=>133,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1625014618427-fbc980b974f5?w=400&q=70'],
            ['name'=>'Travel Tripod Mini','category'=>'tech','price'=>34.00,'original_price'=>null,'badge'=>null,'rating'=>4.4,'review_count'=>76,'is_featured'=>false,'is_flash_deal'=>false,'is_best_seller'=>false,'image_url'=>'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=400&q=70'],
        ];
    }

    private function toObject(array $data): object
    {
        $obj = new \stdClass();
        foreach ($data as $k => $v) {
            $obj->$k = $v;
        }
        $obj->slug = \Illuminate\Support\Str::slug($obj->name);
        $obj->image = $obj->image_url ?: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&q=70';
        $obj->images = [$obj->image];
        $obj->discount_percent = ($obj->original_price && $obj->original_price > $obj->price)
            ? round((1 - $obj->price / $obj->original_price) * 100) : null;
        $obj->description = 'Premium quality travel gear curated by Milestour for the modern explorer.';
        $obj->stock = 100;
        return $obj;
    }

    public function cart()
    {
        return view('marketplace-cart');
    }

    public function checkout()
    {
        return view('marketplace-checkout');
    }

    public function show(string $slug)
    {
        $useDb = MarketplaceProduct::count() > 0;

        if ($useDb) {
            $product = MarketplaceProduct::active()->where('slug', $slug)->firstOrFail();
            $related = MarketplaceProduct::active()
                ->where('category', $product->category)
                ->where('id', '!=', $product->id)
                ->take(10)->get();
        } else {
            // Build from fallback
            $all = collect($this->fallbackProducts())->map(fn($p) => $this->toObject($p));
            $product = $all->first(fn($p) => $p->slug === $slug);
            if (!$product) abort(404);
            $related = $all->filter(fn($p) => $p->category === $product->category && $p->slug !== $slug)->take(10);
        }

        return view('marketplace-product', compact('product', 'related'));
    }

    public function index(Request $request)
    {
        $useDb = MarketplaceProduct::count() > 0;

        if ($useDb) {
            $all        = MarketplaceProduct::active()->orderBy('sort_order')->orderByDesc('created_at')->get();
            $flashDeals = $all->where('is_flash_deal', true)->take(8);
            $todays     = $all->take(10);
            $featured   = $all->where('is_featured', true)->take(8);
            $bestSell   = $all->where('is_best_seller', true)->take(8);
            $allProducts= $all;

            $categories = $all->pluck('category')->unique()->values();
        } else {
            $raw        = $this->fallbackProducts();
            $all        = collect($raw)->map(fn($p) => $this->toObject($p));
            $flashDeals = $all->filter(fn($p) => $p->is_flash_deal)->take(8);
            $todays     = $all->take(10);
            $featured   = $all->filter(fn($p) => $p->is_featured)->take(8);
            $bestSell   = $all->filter(fn($p) => $p->is_best_seller)->take(8);
            $allProducts= $all;
            $categories = $all->pluck('category')->unique()->values();
        }

        // Category sections (image + children)
        $catSectionData = [
            ['name'=>'Backpacks & Bags','slug'=>'backpacks','img'=>'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&q=70','children'=>[['name'=>'Daypacks','img'=>'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&q=70'],['name'=>'Duffel Bags','img'=>'https://images.unsplash.com/photo-1547949003-9792a18a2601?w=100&q=70'],['name'=>'Waist Packs','img'=>'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?w=100&q=70']]],
            ['name'=>'Tech & Gadgets','slug'=>'tech','img'=>'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=400&q=70','children'=>[['name'=>'Power Banks','img'=>'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=100&q=70'],['name'=>'Earbuds','img'=>'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=100&q=70'],['name'=>'Adapters','img'=>'https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=100&q=70']]],
            ['name'=>'Travel Apparel','slug'=>'apparel','img'=>'https://images.unsplash.com/photo-1521336575822-6da63fb45455?w=400&q=70','children'=>[['name'=>'Hoodies','img'=>'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=100&q=70'],['name'=>'Caps & Hats','img'=>'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=100&q=70'],['name'=>'T-Shirts','img'=>'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=100&q=70']]],
            ['name'=>'Accessories','slug'=>'accessories','img'=>'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=70','children'=>[['name'=>'Wallets','img'=>'https://images.unsplash.com/photo-1606924842584-a5f32c74d76a?w=100&q=70'],['name'=>'Neck Pillows','img'=>'https://images.unsplash.com/photo-1586495777744-4e6232bf5d5a?w=100&q=70'],['name'=>'Luggage Tags','img'=>'https://images.unsplash.com/photo-1534308143481-c55f00be8bd7?w=100&q=70']]],
        ];

        $featuredCategories = [
            ['name'=>'Backpacks & Bags','img'=>'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=250&q=70'],
            ['name'=>'Travel Apparel','img'=>'https://images.unsplash.com/photo-1521336575822-6da63fb45455?w=250&q=70'],
            ['name'=>'Accessories','img'=>'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=250&q=70'],
            ['name'=>'Tech & Gadgets','img'=>'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=250&q=70'],
            ['name'=>'Branded Merch','img'=>'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?w=250&q=70'],
            ['name'=>'Travel Essentials','img'=>'https://images.unsplash.com/photo-1578574577315-3fbeb0cecdc2?w=250&q=70'],
            ['name'=>'Footwear','img'=>'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=250&q=70'],
            ['name'=>'Journals','img'=>'https://images.unsplash.com/photo-1517842645767-c639042777db?w=250&q=70'],
        ];

        return view('marketplace', compact(
            'flashDeals', 'todays', 'featured', 'bestSell',
            'allProducts', 'catSectionData', 'featuredCategories'
        ));
    }
}
