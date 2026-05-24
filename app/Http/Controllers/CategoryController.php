<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(string $slug, Request $request)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with('children')
            ->firstOrFail();

        $query = Product::active()
            ->where('category_id', $category->id)
            ->with(['brand']);

        if ($request->brand) {
            $query->whereHas('brand', fn($q) => $q->where('slug', $request->brand));
        }
        if ($request->stock) {
            $query->where('stock_status', $request->stock);
        }
        if ($request->promo) {
            $query->where('is_promo', true);
        }

        $products = $query->orderBy('sort_order')->paginate(24);
        $allCategories = Category::where('is_active', true)->whereNull('parent_id')
            ->orderBy('sort_order')->get();

        return view('categories.show', compact('category', 'products', 'allCategories'));
    }
}
