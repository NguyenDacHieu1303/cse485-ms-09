<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Truyền thống kê giả xuống Dashboard
        $stats = [
            'categories' => 3,
            'products' => 8,
            'inventory_value' => 41380000,


            'categories_count' => 3,
            'products_count' => 8,
            'revenue' => 41380000,
            'total_inventory' => 41380000,
        ];
        
        return view('admin.dashboard', compact('stats'));
    }

    public function about()
    {
        return view('admin.about');
    }
}