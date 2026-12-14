<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AdminArticleController extends Controller
{
    /**
     * Menampilkan seluruh artikel.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(10);

        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Menampilkan form tambah artikel.
     */
    public function create()
    {
        return view('admin.articles.create');
    }

    /**
     * Menyimpan artikel baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'source_name' => 'nullable|string|max:255',
            'source_url' => 'nullable|url|max:2048',
            'published_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ]);

        // Membuat slug otomatis jika tidak diisi.
        $slug = Str::slug(
            $request->input('slug') ?: $request->input('title')
        );

        // Memastikan slug tidak kosong.
        if (empty($slug)) {
            return back()
                ->withInput()
                ->withErrors([
                    'slug' => 'Slug tidak valid. Silakan periksa judul artikel.'
                ]);
        }

        // Memastikan slug unik.
        if (Article::where('slug', $slug)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'slug' => 'Slug sudah digunakan. Silakan gunakan slug lain.'
                ]);
        }

        $validated['slug'] = $slug;

        // Upload gambar.
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        // Mengatur status publikasi.
        $validated['is_published'] = $request->boolean('is_published');

        // Jika diterbitkan tanpa tanggal, gunakan waktu sekarang.
        if ($validated['is_published'] && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        Article::create($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit artikel.
     */
    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Memperbarui artikel.
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'source_name' => 'nullable|string|max:255',
            'source_url' => 'nullable|url|max:2048',
            'published_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ]);

        // Membuat slug otomatis jika tidak diisi.
        $slug = Str::slug(
            $request->input('slug') ?: $request->input('title')
        );

        if (empty($slug)) {
            return back()
                ->withInput()
                ->withErrors([
                    'slug' => 'Slug tidak valid. Silakan periksa judul artikel.'
                ]);
        }

        // Memastikan slug unik selain milik artikel saat ini.
        $slugExists = Article::where('slug', $slug)
            ->where('id', '!=', $article->id)
            ->exists();

        if ($slugExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'slug' => 'Slug sudah digunakan. Silakan gunakan slug lain.'
                ]);
        }

        $validated['slug'] = $slug;

        // Mengganti gambar lama jika ada gambar baru.
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('articles', 'public');

            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }

            $validated['image'] = $newImage;
        }

        // Mengatur status publikasi.
        $validated['is_published'] = $request->boolean('is_published');

        // Jika diterbitkan tanpa tanggal, gunakan waktu sekarang.
        if ($validated['is_published'] && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $article->update($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Menghapus artikel.
     */
    public function destroy(Article $article)
    {
        // Menghapus gambar dari storage.
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        // Menghapus data artikel.
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
