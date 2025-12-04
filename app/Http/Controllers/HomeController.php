<?php

namespace App\Http\Controllers;

use App\Models\Bag;
use App\Models\Category;
use App\Models\Product;
use App\Models\ShippingPolicy;
use App\Models\Subscription;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $bags = Bag::all();
        return view('front.home', compact('products', 'bags'));
    }

    public function allProducts(Request $request)
    {
        // Start query
        $query = Product::query();

        // ===============================
        // APPLY ANIMAL FILTERS
        // ===============================
        if ($request->filter_cat) {

            // Map UI values → s_sku keywords
            $map = [
                'cow' => ['cow', 'cow-ghee', 'cow-milk'],
                'goat' => ['goat', 'goat-milk'],
                'camel' => ['camel', 'camel-milk'],
                'hen' => ['hen', 'chicken', 'egg'],
                'buffalo' => ['buffalo', 'buffalo-ghee', 'buffalo-milk'],
                'sea_food' => ['fish', 'sea', 'sea-food'],
            ];

            $keywords = [];

            foreach ($request->filter_cat as $val) {
                if (array_key_exists($val, $map)) {
                    $keywords = array_merge($keywords, $map[$val]);
                }
            }

            // Apply actual filter on `s_sku`
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('s_sku', 'LIKE', "%$word%");
                }
            });
        }

        // Run final query
        $products = $query->get();

        // Group products by UI category section
        $groupedProducts = $products->groupBy(function ($p) {
            return $p->category ? trim($p->category) : 'Uncategorized';
        });

        // Sidebar category list
        $filterCategories = Product::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('front.all_products', [
            'groupedProducts' => $groupedProducts,
            'filterCategories' => $filterCategories
        ]);
    }


    public function single($id)
    {
        $product = Product::find($id);
        $shipping = ShippingPolicy::first();

        $images = $product->gallery_image;

        if (!$images) {
            $images = [];
        } elseif (is_string($images)) {
            $decoded = json_decode($images, true);
            $images = $decoded ?: explode(',', $images);
        }

        return view('front.single_product', compact('product', 'shipping', 'images'));
    }

    public function allBaskets($id)
    {
        $basket = Bag::find($id);
        $products = Product::all();
        $bag_price = $basket->price;
        $categories = Category::all();

        return view('front.basket', compact('basket', 'products', 'bag_price', 'categories'));
    }

    public function subscriptionPage()
    {
        return view('front.subscription');
    }

    public function milkSubscription()
    {
        $products = Product::all();
        $categories = Category::all();
        $subscriptions = Subscription::all();

        return view('front.milk_subscription', compact('products', 'categories', 'subscriptions'));
    }

    public function yogurtSubscription()
    {
        $products = Product::all();
        $categories = Category::all();
        $subscriptions = Subscription::all();

        return view('front.yogurt_subscription', compact('products', 'categories', 'subscriptions'));
    }
}
