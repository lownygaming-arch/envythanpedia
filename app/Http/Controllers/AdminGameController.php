<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class AdminGameController extends Controller
{
    // =====================================
    // DAFTAR GAME
    // =====================================

    public function index()
    {
        $games = Game::withCount(['servers', 'products'])
            ->latest()
            ->paginate(10);

        return view('admin.games.index', compact('games'));
    }

    // =====================================
    // FORM TAMBAH GAME
    // =====================================

    public function create()
    {
        return view('admin.games.create');
    }

    // =====================================
    // SIMPAN GAME BARU
    // =====================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'initial' => ['nullable', 'string', 'max:10'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
            'is_hot' => ['required', 'boolean'],
            'account_fields' => ['nullable', 'json'],
        ]);

        // MEMBUAT SLUG UNIK
        $originalSlug = Str::slug($validated['name']);
        $slug = $originalSlug;
        $counter = 1;

        while (Game::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // KONVERSI JSON ACCOUNT FIELDS
        $accountFields = !empty($validated['account_fields'])
            ? json_decode($validated['account_fields'], true)
            : [];

        // UPLOAD GAMBAR
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('games', 'public');
        }

        // SIMPAN GAME
        Game::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category' => $validated['category'],
            'initial' => $validated['initial'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_active' => $validated['is_active'],
            'is_hot' => $validated['is_hot'],
            'account_fields' => $accountFields,
        ]);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game berhasil ditambahkan.');
    }

    // =====================================
    // FORM EDIT GAME
    // =====================================

    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    // =====================================
    // UPDATE GAME
    // =====================================

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'initial' => ['nullable', 'string', 'max:10'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
            'is_hot' => ['required', 'boolean'],
            'account_fields' => ['nullable', 'json'],
        ]);

        // MEMBUAT SLUG UNIK
        $originalSlug = Str::slug($validated['name']);
        $slug = $originalSlug;
        $counter = 1;

        while (
            Game::where('slug', $slug)
                ->where('id', '!=', $game->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // KONVERSI JSON ACCOUNT FIELDS
        $accountFields = !empty($validated['account_fields'])
            ? json_decode($validated['account_fields'], true)
            : [];

        // UPLOAD GAMBAR BARU
        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')
                ->store('games', 'public');

            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }

            $game->image = $newImagePath;
        }

        // UPDATE DATA GAME
        $game->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'category' => $validated['category'],
            'initial' => $validated['initial'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
            'is_hot' => $validated['is_hot'],
            'account_fields' => $accountFields,
        ]);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Data game berhasil diperbarui.');
    }

    // =====================================
    // HAPUS GAME
    // =====================================

    public function destroy(Game $game)
    {
        if ($game->products()->exists()) {
            return back()->with(
                'error',
                'Game tidak dapat dihapus karena masih memiliki produk. Nonaktifkan game jika tidak digunakan.'
            );
        }

        if ($game->servers()->exists()) {
            return back()->with(
                'error',
                'Game tidak dapat dihapus karena masih memiliki server. Nonaktifkan game jika tidak digunakan.'
            );
        }

        try {
            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }

            $game->delete();

            return redirect()
                ->route('admin.games.index')
                ->with('success', 'Game berhasil dihapus.');

        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Game tidak dapat dihapus karena masih terhubung dengan data lain.'
            );
        }
    }

    // =====================================
    // AKTIFKAN / NONAKTIFKAN GAME
    // =====================================

    public function toggleStatus(Game $game)
    {
        $game->update([
            'is_active' => !$game->is_active,
        ]);

        return back()->with(
            'success',
            'Status game berhasil diperbarui.'
        );
    }
}
