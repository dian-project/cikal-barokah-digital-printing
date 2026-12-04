<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::latest();

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $galleries = $query->paginate(12)->withQueryString();

        // Mengambil daftar kategori dari database
        $categories = Gallery::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('galleries.index', compact(
            'galleries',
            'categories'
        ));
    }
}
