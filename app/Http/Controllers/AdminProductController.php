<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    /**
     * Menampilkan seluruh produk.
     */
    public function index()
    {
        $products = GameProduct::with('game')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan formulir tambah produk.
     */
    public function create()
    {
        $games = Game::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('games'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => [
                'required',
                'integer',
                'exists:games,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'category' => [
                'nullable',
                'string',
                'max:100',
            ],
            'price' => [
                'required',
                'numeric',
                'min:1',
                'max:9999999999.99',
            ],
            'provider_product_code' => [
                'nullable',
                'string',
                'max:100',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $game = Game::findOrFail($validated['game_id']);

        $baseSku = Str::upper(
            Str::slug($game->slug . '-' . $validated['name'])
        );

        $sku = $baseSku;
        $counter = 1;

        while (GameProduct::where('sku', $sku)->exists()) {
            $sku = $baseSku . '-' . $counter;
            $counter++;
        }

        GameProduct::create([
            'game_id' => $game->id,
            'name' => $validated['name'],
            'sku' => $sku,
            'category' => $validated['category'] ?? null,
            'provider_product_code' => $validated['provider_product_code'] ?? null,
            'price' => $validated['price'],
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit produk.
     */
    public function edit(GameProduct $product)
    {
        $games = Game::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'games'));
    }

    /**
     * Memperbarui produk.
     */
    public function update(Request $request, GameProduct $product)
    {
        $validated = $request->validate([
            'game_id' => [
                'required',
                'integer',
                'exists:games,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'category' => [
                'nullable',
                'string',
                'max:100',
            ],
            'price' => [
                'required',
                'numeric',
                'min:1',
                'max:9999999999.99',
            ],
            'provider_product_code' => [
                'nullable',
                'string',
                'max:100',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $product->update([
            'game_id' => $validated['game_id'],
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'price' => $validated['price'],
            'provider_product_code' => $validated['provider_product_code'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(GameProduct $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Mengubah status produk.
     */
    public function toggleStatus(GameProduct $product)
    {
        $product->update([
            'is_active' => !$product->is_active,
        ]);

        return back()->with(
            'success',
            'Status produk berhasil diperbarui.'
        );
    }
}
