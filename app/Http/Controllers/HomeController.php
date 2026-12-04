<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Service;
use App\Models\Product;
use App\Models\CompanyProfile;

class HomeController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();
        $services = Service::where('is_active', true)->latest()->get();
        $products = Product::latest()->take(6)->get();
        $articles = Article::latest()->take(3)->get();

        return view('home', compact(
            'profile',
            'services',
            'products',
            'articles',
        ));
    }
}