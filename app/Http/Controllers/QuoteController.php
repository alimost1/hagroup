<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use App\Models\QuoteItem;
use App\Models\Product;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index()
    {
        return view('quote.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company'  => 'required|string|max:255',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'phone'    => 'required|string|max:30',
            'ice'      => 'nullable|string|max:20',
            'message'  => 'nullable|string',
            'items'    => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.product_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $quote = QuoteRequest::create($validated);

        foreach ($validated['items'] as $item) {
            $product = isset($item['product_id']) ? Product::find($item['product_id']) : null;
            QuoteItem::create([
                'quote_request_id' => $quote->id,
                'product_id'       => $product?->id,
                'product_name'     => $item['product_name'],
                'product_sku'      => $product?->sku,
                'quantity'         => $item['quantity'],
                'unit_price'       => $product?->current_price,
            ]);
        }

        return back()->with('success', "Votre demande de devis #{$quote->reference} a été envoyée avec succès. Nous vous contacterons sous 24h.");
    }

    // API: add product to session quote cart
    public function addItem(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $cart = session('quote_cart', []);

        $key = "product_{$product->id}";
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $validated['quantity'] ?? 1;
        } else {
            $cart[$key] = [
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'product_sku'  => $product->sku,
                'image_url'    => $product->image_url,
                'unit_price'   => $product->current_price,
                'quantity'     => $validated['quantity'] ?? 1,
            ];
        }

        session(['quote_cart' => $cart]);

        return response()->json([
            'success' => true,
            'count'   => count($cart),
            'message' => "{$product->name} ajouté au devis.",
        ]);
    }

    public function removeItem(Request $request)
    {
        $key = "product_{$request->product_id}";
        $cart = session('quote_cart', []);
        unset($cart[$key]);
        session(['quote_cart' => $cart]);

        return response()->json(['success' => true, 'count' => count($cart)]);
    }

    public function getCart()
    {
        return response()->json(array_values(session('quote_cart', [])));
    }
}
