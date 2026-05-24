<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\PromoBanner;
use App\Models\NewsArticle;
use App\Models\Brand;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->withCount('products')
            ->get();

        $featuredProducts = Product::featured()
            ->with(['category', 'brand'])
            ->orderBy('sort_order')
            ->limit(12)
            ->get();

        $promoProducts = Product::promo()
            ->with(['category', 'brand'])
            ->limit(8)
            ->get();

        $promoBanners = PromoBanner::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $news = NewsArticle::published()
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $bestSellers = Product::active()
            ->orderBy('views', 'desc')
            ->with(['category', 'brand'])
            ->limit(8)
            ->get();

        $newProducts = Product::active()
            ->latest()
            ->with(['category', 'brand'])
            ->limit(8)
            ->get();

        return view('home', compact(
            'categories', 'featuredProducts', 'promoProducts',
            'promoBanners', 'news', 'brands', 'bestSellers', 'newProducts'
        ));
    }
}
