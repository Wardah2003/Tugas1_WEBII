<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts  = Product::count();
        $totalCategories = Category::count();
        $produkHabis    = Product::where('status', 'habis')->count();
        $produkAktif    = Product::where('status', 'aktif')->count();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'produkHabis',
            'produkAktif'
        ));
    }
}