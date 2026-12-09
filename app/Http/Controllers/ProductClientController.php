<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Web Client (API Consumer) - Pertemuan 11.
 *
 * Controller ini tidak mengakses database. Semua data diambil/dikirim
 * ke REST API (App\Http\Controllers\Api\ProductController) lewat Http Facade.
 *
 * PENTING: API_BASE_URL tidak boleh menunjuk ke server yang sama dengan server
 * yang melayani halaman ini bila memakai `php artisan serve` biasa (single
 * thread), karena akan terjadi deadlock -> "cURL error 28: Timeout".
 * Gunakan dua port (8000 untuk API, 8001 untuk client) atau Laragon Apache.
 */
class ProductClientController extends Controller
{
    protected string $baseUrl;

    public function __construct()
    {
        // Jangan hardcode URL: ambil dari .env -> config/services.php
        $this->baseUrl = rtrim((string) config('services.api.url'), '/');
    }

    /**
     * Request dasar: timeout 5 detik + header Accept: application/json
     * + Authorization: Bearer <API_TOKEN> (Pertemuan 12).
     */
    protected function api(): PendingRequest
    {
        return Http::timeout(5)
            ->acceptJson()
            ->withToken((string) config('services.api.token'));
    }

    /** GET /api/products (mendukung ?search=kata_kunci) */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        try {
            $response = $this->api()->get(
                "{$this->baseUrl}/products",
                $search !== '' ? ['search' => $search] : []
            );

            if ($response->successful()) {
                $products = $response->json()['data'] ?? [];

                return view('products_client.index', compact('products', 'search'));
            }

            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Gagal memuat API: ' . $response->status());
        } catch (\Exception $e) {
            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('products_client.create');
    }

    /** POST /api/products */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        try {
            $response = $this->api()->post("{$this->baseUrl}/products", $this->payload($request));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', $response->json('message') ?? 'Produk berhasil disimpan.');
            }

            return $this->failedResponse($response, 'Gagal simpan ke API.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    /** GET /api/products/{id} -> isi form edit */
    public function edit(string $id)
    {
        try {
            $response = $this->api()->get("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                $product = $response->json()['data'];

                return view('products_client.edit', compact('product'));
            }

            return redirect()->route('client.products.index')
                ->with('error', 'Produk tidak ditemukan di API.');
        } catch (\Exception $e) {
            return redirect()->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    /** PUT /api/products/{id} */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        try {
            $response = $this->api()->put("{$this->baseUrl}/products/{$id}", $this->payload($request));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil diupdate!');
            }

            return $this->failedResponse($response, 'Gagal mengupdate data di API.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    /** DELETE /api/products/{id} */
    public function destroy(string $id)
    {
        try {
            $response = $this->api()->delete("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil dihapus dari API.');
            }

            return back()->with('error', 'Gagal menghapus data di API.');
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    /** Data yang dikirim ke API. API memakai field "title" untuk nama produk. */
    protected function payload(Request $request): array
    {
        return [
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'price'       => $request->input('price'),
            'stock'       => $request->input('stock'),
        ];
    }

    /**
     * Tangani respon gagal dari API.
     * Status 422 = validasi API gagal -> tampilkan pesan per-field di form.
     */
    protected function failedResponse(Response $response, string $fallback)
    {
        if ($response->status() === 422) {
            $errors = $response->json('errors') ?? [];

            return back()->withInput()->withErrors($errors)
                ->with('error', $response->json('message') ?? 'Validasi dari API gagal.');
        }

        return back()->withInput()->with('error', $fallback . ' (HTTP ' . $response->status() . ')');
    }
}
