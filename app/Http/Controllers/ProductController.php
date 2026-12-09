<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('id')->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        // Upload gambar (opsional) ke storage/app/public/products
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $filename = $this->safeFilename($file);
            $validated['image'] = $file->storeAs('products', $filename, 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Data Produk berhasil ditambahkan');
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $validated = $this->validated($request);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $file = $request->file('image');
            $filename = $this->safeFilename($file);
            $validated['image'] = $file->storeAs('products', $filename, 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Data Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus file gambar dari storage saat produk dihapus
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Data Produk berhasil dihapus!');
    }

    /**
     * Nama file aman (tanpa spasi/karakter khusus) agar URL gambar selalu valid.
     */
    private function safeFilename($file): string
    {
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'gambar';

        return time() . '_' . Str::limit($name, 60, '') . '.' . strtolower($file->extension());
    }

    /**
     * Validasi server-side (Soal 3) + validasi upload gambar (Pertemuan 9).
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|min:5|max:255',
            'description' => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|numeric|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'title.required'       => 'Nama produk wajib diisi.',
            'title.min'            => 'Nama produk minimal 5 karakter.',
            'price.required'       => 'Harga wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'price.min'            => 'Harga tidak boleh negatif.',
            'stock.required'       => 'Stok wajib diisi.',
            'stock.numeric'        => 'Stok harus berupa angka.',
            'stock.integer'        => 'Stok harus berupa bilangan bulat.',
            'stock.min'            => 'Stok tidak boleh negatif.',
            'image.image'          => 'File harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
