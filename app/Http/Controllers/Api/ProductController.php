<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // GET /api/products?search=kata_kunci (cari di judul atau deskripsi)
        if ($request->filled('search')) {
            $keyword = $request->input('search');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'List of products',
            'data'    => $query->get(),
        ]);
    }

    public function show(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->notFound();
        }

        return response()->json([
            'success' => true,
            'message' => 'Product details',
            'data'    => $product,
        ]);
    }

    public function store(Request $request)
    {
        $this->normalize($request);

        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        // Kalau category_id tidak dikirim, pakai kategori "Umum" (dibuat otomatis)
        if (empty($validated['category_id'])) {
            $validated['category_id'] = Category::firstOrCreate(['name' => 'Umum'])->id;
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data'    => $product,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->notFound();
        }

        $this->normalize($request);

        $validated = $request->validate([
            'category_id' => 'sometimes|nullable|exists:categories,id',
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|required|numeric|min:0',
            'stock'       => 'sometimes|required|integer|min:0',
        ]);

        if (array_key_exists('category_id', $validated) && empty($validated['category_id'])) {
            unset($validated['category_id']);
        }

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data'    => $product,
        ]);
    }

    public function destroy(?string $id = null)
    {
        if ($id === null) {
            return response()->json([
                'success' => false,
                'message' => 'ID produk wajib diisi, contoh: DELETE /api/products/1',
            ], 422);
        }

        $product = Product::find($id);

        if (!$product) {
            return $this->notFound();
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ]);
    }

    /** Terima field "name" (seperti di slide) sebagai alias dari "title". */
    private function normalize(Request $request): void
    {
        if (!$request->filled('title') && $request->filled('name')) {
            $request->merge(['title' => $request->input('name')]);
        }
    }

    private function notFound()
    {
        return response()->json([
            'success' => false,
            'message' => 'Product not found',
        ], 404);
    }
}
