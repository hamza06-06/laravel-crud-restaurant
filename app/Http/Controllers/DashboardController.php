<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Sécurité : admin uniquement
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('menu');
        }

        return view('dashboard', [
            'categoriesCount' => Category::count(),
            'productsCount' => Product::count(),
            'productsWithImageCount' => Product::whereNotNull('image')->count(),
            'latestProducts' => Product::latest()->take(5)->get(),
        ]);
    }
}
