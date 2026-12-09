<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Detail Produk') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Informasi Detail Produk</h3>
                        <p class="ui-sub">{{ $product->title }}</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="ui-btn ui-btn-ghost">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Kembali ke Daftar Produk
                    </a>
                </div>

                <div class="ui-card-body">
                    {{-- Gambar Produk --}}
                    <div class="ui-show-img">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                        @else
                            <span class="ui-hint">Belum ada gambar produk</span>
                        @endif
                    </div>

                    <dl class="ui-info" style="padding:0;">
                        <div class="ui-info-row">
                            <dt>Nama Produk</dt>
                            <dd>{{ $product->title }}</dd>
                        </div>
                        <div class="ui-info-row">
                            <dt>Kategori</dt>
                            <dd>{{ $product->category->name ?? '-' }}</dd>
                        </div>
                        <div class="ui-info-row">
                            <dt>Deskripsi Produk</dt>
                            <dd>{{ $product->description ?? '-' }}</dd>
                        </div>
                        <div class="ui-info-row">
                            <dt>Harga Produk</dt>
                            <dd>Rp {{ number_format($product->price, 0, ',', '.') }}</dd>
                        </div>
                        <div class="ui-info-row">
                            <dt>Stok Produk</dt>
                            <dd>{{ $product->stock }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
