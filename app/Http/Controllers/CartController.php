<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // ======================================================
    // SHOW CART PAGE
    // ======================================================
    public function index()
    {
        return view('front.cart_page');
    }


    // ======================================================
    // NORMAL PRODUCT ADD TO CART  (kept same)
    // ======================================================
    public function add(Request $request)
    {
        $productId = $request->product_id;
        $qty = $request->qty ?? 1;

        $product = Product::findOrFail($productId);

        $cart = session()->get('cart', []);

        if (!isset($cart[$productId])) {
            $cart[$productId] = [
                'type' => 'product',
                'name' => $product->product_name,
                'price' => $product->total_selling_price
                    ?? $product->s_discount_price
                    ?? $product->s_price
                    ?? 0,
                'image' => $product->featured_image,
                'qty' => (int) $qty
            ];
        } else {
            $cart[$productId]['qty'] += (int) $qty;
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => $product->product_name . " added to cart",
            'cart_count' => count($cart)
        ]);
    }



    // ======================================================
    // ✨ NEW FIXED SUBSCRIPTION ADD TO CART (FINAL VERSION)
    // ======================================================
    public function addSubscription(Request $request)
    {
        // Validate incoming data
        $data = $request->validate([
            'city' => 'required|string',
            'milk' => 'required|string',
            'unit' => 'required|string',
            'quantity' => 'required|numeric|min:1',
            'months' => 'required|numeric|min:1',
            'perBottlePrice' => 'required|numeric',
            'totalAmount' => 'required|numeric',
            'dates' => 'required|array',
            'time_slot_id' => 'nullable',
        ]);

        // Build subscription item
        $subscriptionItem = [
            'id' => uniqid('sub_'),
            'type' => 'subscription',
            'city' => $data['city'],
            'milk' => $data['milk'],
            'unit' => $data['unit'],
            'quantity' => (int) $data['quantity'],
            'months' => (int) $data['months'],
            'dates' => $data['dates'],
            'time_slot_id' => $data['time_slot_id'],
            'price' => (float) $data['totalAmount'],
            'name' => ucfirst($data['milk']) . " Milk Subscription",
            'image' => 'Assets/filteration_images/' . $data['milk'] . '_filteration.png',
        ];

        // ❗ Store ONLY this single item — will be imported by cart page
        session()->put('subscription_cart_item', $subscriptionItem);

        return response()->json([
            'success' => true,
            'message' => "Subscription added to cart"
        ]);
    }
}
