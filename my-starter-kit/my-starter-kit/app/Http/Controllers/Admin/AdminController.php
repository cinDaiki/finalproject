<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Dashboard statistics
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_admins' => User::where('is_admin', true)->count(),
            'recent_users' => User::latest()->take(5)->get(),
            'recent_products' => Product::with('category')->latest()->take(5)->get(),
            'low_stock_products' => Product::where('stock', '<', 10)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Show admin settings page
     */
    public function settings()
    {
        return view('admin.settings');
    }
} 