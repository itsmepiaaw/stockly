<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Barang::count();
        $totalCategories = Category::count();
        $totalStock = Barang::sum('stok');

        $lowStockProducts = Barang::where('stok', '<=', 5)->count();

        $recentProducts = Barang::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'lowStockProducts',
            'recentProducts'
        ));
    }
}
