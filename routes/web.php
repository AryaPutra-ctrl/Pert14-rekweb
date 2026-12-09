<?php

use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\AdminProfile;
use App\Models\User;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
});

// Products (Role Admin) - diletakkan sebelum route {id}
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// Products Umum (Semua User Login)
Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

    // Halaman About Admin (statis) - bisa dilihat semua user login
    Route::get('/about-admin', function () {
        // Admin yang sedang login melihat profilnya sendiri; user biasa melihat profil admin pertama.
        $admin   = auth()->user()->role === 'admin'
            ? auth()->user()
            : (User::where('role', 'admin')->orderBy('id')->first() ?? auth()->user());
        $profile = AdminProfile::forUser($admin);

        return view('about-admin', compact('admin', 'profile'));
    })->name('about-admin');
});

// ---------------------------------------------------------------------------
// Pertemuan 11: Web Client yang mengonsumsi REST API (/api/products)
// Controller ini TIDAK menyentuh database, semua data diambil via Http Facade.
// ---------------------------------------------------------------------------
Route::prefix('client/products')
    ->name('client.products.')
    ->middleware('auth')
    ->group(function () {
        // Admin saja: tambah, ubah, hapus (diletakkan sebelum rute {id})
        Route::middleware('role:admin')->group(function () {
            Route::get('/create', [ProductClientController::class, 'create'])->name('create');
            Route::post('/', [ProductClientController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ProductClientController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ProductClientController::class, 'update'])->name('update');
            Route::delete('/{id}', [ProductClientController::class, 'destroy'])->name('destroy');
        });

        // Semua user login: lihat daftar produk
        Route::get('/', [ProductClientController::class, 'index'])->name('index');
    });

// Route::get('/admin-profile', [AdminProfileController::class, 'show'])
//     ->middleware('auth')
//     ->name('admin-profile.show');

Route::middleware('role:admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/about-admin', [ProfileController::class, 'updateAbout'])->name('about-admin.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // // Soal 4: /about memakai halaman profil admin yang sudah dibuat
    // Route::get('/about', [AdminProfileController::class, 'show'])->name('about');


    // Route::get('/admin-profile/edit', [AdminProfileController::class, 'edit'])->name('admin-profile.edit');
    // Route::put('/admin-profile', [AdminProfileController::class, 'update'])->name('admin-profile.update');
});

require __DIR__.'/auth.php';

// Fallback untuk menampilkan gambar dari storage/app/public.
// Jika symlink public/storage sudah ada (php artisan storage:link), web server
// melayani file langsung. Jika belum ada, route ini yang melayani gambarnya.
Route::get('/storage/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('storage.fallback');
