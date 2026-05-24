<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'brand', 'images'])
            ->firstOrFail();

        $product->increment('views');

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'images'])
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }

    public function index(Request $request)
    {
        $query = Product::active()->with(['category', 'brand', 'images']);

        if ($request->category) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $query->where('category_id', $category->id);
        }

        if ($request->brand) {
            $query->whereHas('brand', fn($q) => $q->where('slug', $request->brand));
        }

        if ($request->promo) {
            $query->promo();
        }

        if ($request->q) {
            $query->where('name', 'like', "%{$request->q}%")
                  ->orWhere('sku', 'like', "%{$request->q}%")
                  ->orWhere('reference', 'like', "%{$request->q}%");
        }

        $products = $query->orderBy('sort_order')->paginate(24);

        return view('products.index', compact('products'));
    }

    // API endpoint for Alpine.js
    public function api(Request $request)
    {
        $query = Product::active()->with(['category', 'brand', 'images']);

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->featured) {
            $query->featured();
        }
        if ($request->promo) {
            $query->promo();
        }
        if ($request->q) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        $products = $query->orderBy('sort_order')
            ->limit($request->limit ?? 12)
            ->get()
            ->map(fn($p) => [
                'id'           => $p->id,
                'name'         => $p->name,
                'slug'         => $p->slug,
                'sku'          => $p->sku,
                'price'        => $p->price,
                'promo_price'  => $p->promo_price,
                'current_price'=> $p->current_price,
                'is_promo'     => $p->is_promo,
                'stock_status' => $p->stock_status,
                'stock_label'  => $p->stock_label,
                'stock_color'  => $p->stock_color,
                'image_url'    => $p->image_url,
                'category'     => $p->category?->name,
                'brand'        => $p->brand?->name,
            ]);

        return response()->json($products);
    }
}
