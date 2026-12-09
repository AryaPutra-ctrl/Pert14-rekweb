@php
    $isAdmin = auth()->user()->role === 'admin';
    $kolom   = 6; // No, Nama, Deskripsi, Harga, Stok, Aksi (Admin)
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Daftar Produk (Konsumsi REST API)') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container">

            @include('products_client._flash')

            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Data Produk dari REST API</h3>
                        <p class="ui-sub">Data diambil lewat HTTP GET ke <code>{{ config('services.api.url') }}/products</code></p>
                    </div>

                    @if ($isAdmin)
                        <a href="{{ route('client.products.create') }}" class="ui-btn ui-btn-primary">+ Tambah Produk</a>
                    @endif
                </div>

                {{-- Pencarian dikirim ke API sebagai GET /api/products?search=kata_kunci --}}
                <form method="GET" action="{{ route('client.products.index') }}" class="ui-toolbar">
                    <div class="ui-search">
                        <input type="search" name="search" value="{{ $search }}" class="ui-input"
                               placeholder="Cari nama atau deskripsi produk" aria-label="Cari produk" autocomplete="off">
                    </div>
                    <button type="submit" class="ui-btn ui-btn-primary">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('client.products.index') }}" class="ui-btn ui-btn-ghost">Reset</a>
                    @endif
                    <span class="ui-result">{{ count($products) }} data</span>
                </form>

                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th class="ui-center" style="width:60px;">No</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                @if ($isAdmin)
                                    <th class="ui-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $index => $item)
                                <tr>
                                    <td class="ui-center ui-num">{{ $index + 1 }}</td>
                                    <td><span class="ui-name">{{ $item['title'] }}</span></td>
                                    <td>{{ $item['description'] ?? '-' }}</td>
                                    <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td>{{ $item['stock'] }}</td>
                                    @if ($isAdmin)
                                        <td>
                                            <div class="ui-actions">
                                                <a href="{{ route('client.products.edit', $item['id']) }}" class="ui-btn ui-btn-warning">Edit</a>

                                                {{-- Hapus: form POST + @csrf + @method('DELETE'), bukan link GET --}}
                                                <form action="{{ route('client.products.destroy', $item['id']) }}" method="POST"
                                                      data-confirm
                                                      data-confirm-title="Hapus data produk?"
                                                      data-confirm-text="Produk {{ $item['title'] }} akan dihapus dari API."
                                                      data-confirm-label="Hapus data">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ui-btn ui-btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? $kolom : $kolom - 1 }}">
                                        <div class="ui-empty">
                                            <strong>{{ $search !== '' ? 'Tidak ada hasil yang cocok' : 'Data produk kosong' }}</strong>
                                            {{ $search !== '' ? 'Coba kata kunci lain.' : 'Belum ada produk yang dikembalikan oleh API.' }}
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
