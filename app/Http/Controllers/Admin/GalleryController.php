<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    
    public function index(Request $request)
    {
    $query = Gallery::latest();

    // Pencarian berdasarkan nama atau kategori
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('category', 'like', '%' . $search . '%');
        });
    }

    $galleries = $query->paginate(10)->withQueryString();

    return view('admin.galleries.index', compact('galleries'));
    }


    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['image'] = $request->file('image')
            ->store('galleries', 'public');

        Gallery::create($validated);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }


public function edit($id)
{
    $gallery = Gallery::findOrFail($id);

    return view('admin.galleries.edit', compact('gallery'));
}

public function update(Request $request, $id)
{
    $gallery = Gallery::findOrFail($id);

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'category' => 'required|string|max:100',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($gallery->image);

        $validated['image'] = $request->file('image')
            ->store('galleries', 'public');
    }

    $gallery->update($validated);

    return redirect()
        ->route('admin.galleries.index')
        ->with('success', 'Data galeri berhasil diperbarui.');
}


public function destroy($id)
{
    $gallery = Gallery::findOrFail($id);

    // Hapus file foto dari storage
    Storage::disk('public')->delete($gallery->image);

    // Hapus data dari database
    $gallery->delete();

    return redirect()
        ->route('admin.galleries.index')
        ->with('success', 'Foto galeri berhasil dihapus.');
}

}
