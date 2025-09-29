<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders   = 53;   // nanti bisa pakai tabel orders
        $totalUsers    = 150;  // nanti bisa pakai tabel users

        return view('dashboard.index', compact('totalProducts', 'totalOrders', 'totalUsers'));
    }
}
