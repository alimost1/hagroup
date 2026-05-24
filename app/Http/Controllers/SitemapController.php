<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\NewsArticle;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $products = Product::all();
        $categories = Category::all();
        $articles = NewsArticle::all();

        $content = view('sitemap', compact('products', 'categories', 'articles'))->render();

        return response($content, 200)
            ->header('Content-Type', 'text/xml');
    }
}
