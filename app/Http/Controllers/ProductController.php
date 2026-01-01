<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Inertia\Inertia;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Show product listing page
     * - Accessible to both guest and authenticated users
     * - Cart count is calculated only for logged-in users
    */
    public function index()
    {
        // Fetch latest products for listing
        $products = Product::query()->latest()->get();

        // Calculate cart count only for logged-in users
        $cartCount = 0;
        if (Auth::check()) {
            $cartCount = CartItem::where('user_id', Auth::id())->sum('quantity');
        }

        // Render products page with cart count
        return Inertia::render('products/Index', [
            'products' => $products,
            'cartCount' => $cartCount,
        ]);
    }
}
