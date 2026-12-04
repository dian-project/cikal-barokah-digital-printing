<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Service;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArticles = Article::count();
        $totalServices = Service::count();
        $totalProducts = Product::count();

        return view('admin.dashboard', compact(
            'totalArticles',
            'totalServices',
            'totalProducts',
        ));
    }
}
