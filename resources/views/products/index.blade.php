@php
    $isAdmin       = auth()->user()->role === 'admin';
    $totalProduk   = $products->count();
    $totalStok     = $products->sum('stock');
    $stokMenipis   = $products->where('stock', '<=', 10)->count();
    $kolom         = 7; // No, Nama, Deskripsi, Harga, Stok, Gambar, Aksi
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Daftar Produk') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container">

            {{-- Pesan sukses: hilang otomatis --}}
            @if (session('success'))
                <div class="ui-toast" role="status">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                    <button type="button" data-close aria-label="Tutup">&times;</button>
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="ui-stats">
                <div class="ui-stat">
                    <p class="ui-stat-label">Total produk</p>
                    <p class="ui-stat-value" data-count="{{ $totalProduk }}">{{ number_format($totalProduk, 0, ',', '.') }}</p>
                    <span class="ui-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></span>
                </div>
                <div class="ui-stat">
                    <p class="ui-stat-label">Total stok</p>
                    <p class="ui-stat-value" data-count="{{ $totalStok }}">{{ number_format($totalStok, 0, ',', '.') }}</p>
                    <span class="ui-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg></span>
                </div>
                <div class="ui-stat">
                    <p class="ui-stat-label">Stok menipis</p>
                    <p class="ui-stat-value" data-count="{{ $stokMenipis }}">{{ $stokMenipis }}</p>
                    <p class="ui-stat-note">stok 10 atau kurang</p>
                    <span class="ui-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></span>
                </div>
            </div>

            <div class="ui-card" data-table>
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Data Produk</h3>
                        <p class="ui-sub">
                            {{ $isAdmin ? 'Cari, urutkan, atau kelola data produk.' : 'Cari dan lihat data produk.' }}
                        </p>
                    </div>

                    {{-- Hanya Admin yang bisa melihat tombol Tambah Produk --}}
                    @if ($isAdmin)
                        <a href="{{ route('products.create') }}" class="ui-btn ui-btn-primary">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah Produk
                        </a>
                    @endif
                </div>

                @if ($totalProduk > 0)
                    <div class="ui-toolbar">
                        <div class="ui-search">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0z"/></svg>
                            <input type="search" class="ui-input" data-search placeholder="Cari nama atau deskripsi produk" aria-label="Cari produk" autocomplete="off">
                            <span class="ui-kbd" aria-hidden="true">/</span>
                        </div>
                        <span class="ui-result" data-result-label aria-live="polite">{{ $totalProduk }} data</span>
                    </div>
                @endif

                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th class="ui-center" style="width:60px;">No</th>
                                <th data-sort="nama">Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Gambar Produk</th>
                                <th class="ui-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr data-row style="--i: {{ (int) $loop->index }};"
                                    data-text="{{ mb_strtolower($product->title . ' ' . $product->description) }}">
                                    <td class="ui-center ui-num" data-no>{{ $loop->iteration }}</td>
                                    <td data-value="{{ $product->title }}">
                                        <span class="ui-name">{{ $product->title }}</span>
                                    </td>
                                    <td>{{ $product->description ?? '-' }}</td>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td>{{ $product->stock }}</td>

                                    {{-- Gambar produk --}}
                                    <td>
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" class="ui-thumb">
                                        @else
                                            <span class="ui-hint">Belum ada gambar</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="ui-actions">
                                            {{-- Tombol Detail (semua user login) --}}
                                            <a href="{{ route('products.show', $product->id) }}" class="ui-btn ui-btn-primary">
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                Detail
                                            </a>

                                            {{-- Tombol Edit & Hapus hanya untuk Admin --}}
                                            @if ($isAdmin)
                                                <a href="{{ route('products.edit', $product->id) }}" class="ui-btn ui-btn-warning">
                                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.943L6 18l1.229-4.414A4 4 0 018 12.172L9 13z"/></svg>
                                                    Edit
                                                </a>

                                                {{-- Tombol Hapus --}}
                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                      data-confirm
                                                      data-confirm-title="Hapus data produk?"
                                                      data-confirm-text="Produk {{ $product->title }} akan dihapus permanen dan tidak bisa dikembalikan."
                                                      data-confirm-label="Hapus data">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ui-btn ui-btn-danger">
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $kolom }}">
                                        <div class="ui-empty">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                            <strong>Belum ada data produk</strong>
                                            @if ($isAdmin)
                                                Tambahkan produk pertama untuk mulai mengelola data.
                                                <a href="{{ route('products.create') }}" class="ui-btn ui-btn-primary">Tambah Produk</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                            <tr data-no-match hidden>
                                <td colspan="{{ $kolom }}">
                                    <div class="ui-empty">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0z"/></svg>
                                        <strong>Tidak ada hasil yang cocok</strong>
                                        Coba kata kunci lain.
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
