<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Tambah Produk (POST ke API)') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            @include('products_client._flash')

            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Tambah Produk Baru</h3>
                        <p class="ui-sub">Data dikirim ke REST API lewat HTTP POST.</p>
                    </div>
                    <a href="{{ route('client.products.index') }}" class="ui-btn ui-btn-ghost">Kembali</a>
                </div>

                <div class="ui-card-body">
                    <form action="{{ route('client.products.store') }}" method="POST">
                        @csrf
                        @include('products_client._form-fields', ['product' => null])

                        <div class="ui-form-actions">
                            <button type="submit" class="ui-btn ui-btn-primary">Simpan ke API</button>
                            <a href="{{ route('client.products.index') }}" class="ui-btn ui-btn-ghost">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
