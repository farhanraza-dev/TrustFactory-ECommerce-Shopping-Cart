<?php

namespace App\Http\Controllers;

use App\Jobs\SendLowStockAlertJob;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * Show authenticated user's cart
    */
    public function index()
    {
        // Load cart items along with product details
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return Inertia::render('cart/Index', [
            'items' => $items,
        ]);
    }

    /**
     * Add product to cart
     * - Uses DB transaction to keep stock + cart in sync
     * - Locks product row to avoid race conditions
    */
    public function store(Request $request)
    {
        // Basic request validation
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        // Use DB transaction to keep stock + cart in sync
        DB::transaction(function () use ($data) {
            // Lock product row to avoid race conditions
            $product = Product::where('id', $data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent adding more than available stock
            if ($data['quantity'] > $product->stock_quantity) {
                abort(422, 'Requested quantity exceeds available stock.');
            }

             // Reduce stock immediately
            $product->decrement('stock_quantity', $data['quantity']);

            // Create or update cart item
            // If product already exists in cart, quantity is incremented
            CartItem::updateOrCreate(
                [
                    'user_id'    => Auth::id(),
                    'product_id' => $product->id,
                ],
                [
                    'quantity' => DB::raw('quantity + ' . (int)$data['quantity']),
                ]
            );

            // Trigger low stock alert if threshold is crossed
            if ($product->fresh()->stock_quantity <= $product->low_stock_threshold) {
                SendLowStockAlertJob::dispatch($product->id);
            }
        });

        // Redirect user to cart page after successful add
        return redirect()->route('cart.index');
    }

    /**
     * Update quantity of a cart item
    */
    public function update(Request $request, CartItem $cartItem)
    {
        // Ensure user can only modify their own cart
        abort_unless($cartItem->user_id === Auth::id(), 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = $cartItem->product;

        // Do not allow quantity more than available stock
        if ($data['quantity'] > $product->stock_quantity) {
            return back()->withErrors([
                'quantity' => 'Requested quantity exceeds available stock.',
            ]);
        }

        // Update quantity of cart item
        $cartItem->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Cart updated.');
    }

    /**
     * Remove a cart item
    */
    public function destroy(CartItem $cartItem)
    {
        // Ensure user can only remove their own cart items
        abort_unless($cartItem->user_id === Auth::id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Item removed.');
    }
}
