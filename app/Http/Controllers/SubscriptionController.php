<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    // ===========================
    // LIST PAGE
    // ===========================
    public function index()
    {
        $subscriptions = Subscription::all();
        return view('subscriptions.index', compact('subscriptions'));
    }

    // ===========================
    // CREATE PAGE
    // ===========================
    public function create()
    {
        $milkVarieties = ['cow', 'buffalo', 'goat', 'camel'];
        $cities = ['Dubai', 'Sharjah', 'Ajman', 'Abu Dhabi', 'Al Ain', 'Fujairah', 'Ras Al Khaimah', 'Umm Al Quwain'];
        return view('subscriptions.create', compact('milkVarieties', 'cities'));
    }

    // ===========================
    // STORE
    // ===========================
    public function store(Request $request)
    {
        Subscription::create([
            'subscription' => $request->subscription,   // milk / yogurt
            'city' => $request->city,
            'milk_variety' => $request->milk_variety,
            'unit_1l_price' => $request->unit_1l_price,
            'unit_1_5l_price' => $request->unit_1_5l_price,
            'unit_500g_price' => $request->unit_500g_price,
            'unit_1kg_price' => $request->unit_1kg_price,
        ]);

        return redirect('/subscriptions-list')->with('success', 'Subscription added successfully.');
    }

    // ===========================
    // EDIT
    // ===========================
    public function edit($id)
    {
        $subscription = Subscription::findOrFail($id);
        $milkVarieties = ['cow', 'buffalo', 'goat', 'camel'];
        $cities = ['Dubai', 'Sharjah', 'Ajman', 'Abu Dhabi', 'Al Ain', 'Fujairah', 'Ras Al Khaimah', 'Umm Al Quwain'];

        return view('subscriptions.edit', compact('subscription', 'milkVarieties', 'cities'));
    }

    // ===========================
    // UPDATE
    // ===========================
    public function update(Request $request, $id)
    {
        $item = Subscription::findOrFail($id);

        $item->update([
            'subscription' => $request->subscription,
            'city' => $request->city,
            'milk_variety' => $request->milk_variety,
            'unit_1l_price' => $request->unit_1l_price,
            'unit_1_5l_price' => $request->unit_1_5l_price,
            'unit_500g_price' => $request->unit_500g_price,
            'unit_1kg_price' => $request->unit_1kg_price,
        ]);

        return redirect('/subscriptions-list')->with('success', 'Subscription updated successfully.');
    }

    // ===========================
    // DELETE
    // ===========================
    public function destroy($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();
        return redirect('/subscriptions-list')->with('success', 'Subscription deleted successfully.');
    }


    // ==========================================================
    // MILK PRICE API  (used in milk-subscription page)
    // ==========================================================
    public function getPrice(Request $request)
    {
        $city = $request->query('city');
        $milkType = $request->query('milk_type');
        $unit = $request->query('unit');

        if (!$city || !$milkType || !$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request',
            ]);
        }

        // Fetch subscription where type = milk
        $priceRecord = Subscription::where('subscription', 'milk')
            ->where('city', $city)
            ->where('milk_variety', $milkType)
            ->first();

        if (!$priceRecord) {
            return response()->json([
                'success' => false,
                'message' => 'No record found for this city and milk type.',
            ]);
        }

        // Return unit price
        $price = match ($unit) {
            '1L'   => $priceRecord->unit_1l_price,
            '1.5L' => $priceRecord->unit_1_5l_price,
            default => null
        };

        if (!$price) {
            return response()->json([
                'success' => false,
                'message' => 'Price not available for selected unit.',
            ]);
        }

        return response()->json([
            'success' => true,
            'price' => $price,
        ]);
    }


    // ==========================================================
    // YOGURT PRICE API  (used in yogurt-subscription page)
    // ==========================================================
    public function getYogurtPrice(Request $request)
    {
        $city = $request->query('city');
        $yogurtType = $request->query('yogurt_type');  // (camel / goat / cow etc.)
        $unit = $request->query('unit');

        if (!$city || !$yogurtType || !$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request',
            ]);
        }

        $priceRecord = Subscription::where('subscription', 'yogurt')
            ->where('city', $city)
            ->where('milk_variety', $yogurtType)
            ->first();

        if (!$priceRecord) {
            return response()->json([
                'success' => false,
                'message' => 'No record found.',
            ]);
        }

        $price = match ($unit) {
            '1KG' => $priceRecord->unit_1kg_price,
            '500g' => $priceRecord->unit_500g_price,
            default => null
        };

        if (!$price) {
            return response()->json([
                'success' => false,
                'message' => 'Price not found for selected unit.',
            ]);
        }

        return response()->json([
            'success' => true,
            'price' => $price,
        ]);
    }


    // ==========================================================
    // DELIVERY TIME SLOTS API
    // ==========================================================
    public function getCityTimeSlots($city)
    {
        if (!$city) {
            return response()->json([]);
        }

        $timeSlots = DB::table('delivery_times')
            ->where('city', $city)
            ->select('id', 'time', 'charge')
            ->get();

        return response()->json($timeSlots);
    }
}