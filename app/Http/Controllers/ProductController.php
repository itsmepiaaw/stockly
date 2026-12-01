<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Barang::with('category')->latest()->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:barangs,kode_barang'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
        ]);

        Barang::create([
            'category_id' => $validated['category_id'],
            'nama_barang' => $validated['name'],
            'kode_barang' => $validated['sku'],
            'harga' => $validated['price'],
            'stok' => $validated['stock'],
            'satuan' => $validated['satuan'],
            'deskripsi' => $validated['description'] ?? null,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Barang $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Barang $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('barangs', 'kode_barang')->ignore($product->id),
            ],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
        ]);

        $product->update([
            'category_id' => $validated['category_id'],
            'nama_barang' => $validated['name'],
            'kode_barang' => $validated['sku'],
            'harga' => $validated['price'],
            'stok' => $validated['stock'],
            'satuan' => $validated['satuan'],
            'deskripsi' => $validated['description'] ?? null,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Barang $product)
    {
        if ($product->transaksis()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}