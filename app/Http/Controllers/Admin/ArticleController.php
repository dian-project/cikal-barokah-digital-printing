<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
    $perPage = $request->get('show', 5);

    $perPage = in_array((int) $perPage, [5, 10, 25, 50])
        ? (int) $perPage
        : 5;

    $articles = Article::latest()
        ->paginate($perPage)
        ->withQueryString();

    return view('admin.articles.index', compact('articles', 'perPage'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        Article::create($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {

            // Hapus gambar lama dari penyimpanan Laravel
            if ($article->image) {
                if (str_starts_with($article->image, 'uploads/')) {
                    $oldPath = public_path($article->image);

                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                } else {
                    Storage::disk('public')->delete($article->image);
                }
            }

            // Simpan gambar baru
            $validated['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        if ($article->image) {
            if (str_starts_with($article->image, 'uploads/')) {
                $imagePath = public_path($article->image);

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            } else {
                Storage::disk('public')->delete($article->image);
            }
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
