<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function services(Request $request)
    {
        $search = $request->query('search');

        $services = Service::where('is_active', true)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('catalog.services', compact('services', 'search'));
    }

    public function products(Request $request)
    {
        $search = $request->query('search');

        $products = Product::when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('catalog.products', compact('products', 'search'));
    }

    public function show($id)
    {
    $product = \App\Models\Product::findOrFail($id);

    return view('catalog.product-detail', compact('product'));
    }
}
