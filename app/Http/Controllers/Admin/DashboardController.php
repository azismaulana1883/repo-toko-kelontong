<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $storeId = auth()->user()->store?->id;
        $totalProducts = Product::where('store_id', $storeId)->count();
        $totalOrders = Order::where('store_id', $storeId)->count();
        
        return view('admin.dashboard', compact('totalProducts', 'totalOrders'));
    }
}
