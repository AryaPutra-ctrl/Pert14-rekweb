<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Edit Produk (PUT ke API)') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            @include('products_client._flash')

            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Edit Produk</h3>
                        <p class="ui-sub">Perubahan dikirim ke REST API lewat HTTP PUT.</p>
                    </div>
                    <a href="{{ route('client.products.index') }}" class="ui-btn ui-btn-ghost">Kembali</a>
                </div>

                <div class="ui-card-body">
                    <form action="{{ route('client.products.update', $product['id']) }}" method="POST">
                        @csrf
                        {{-- Form HTML hanya mendukung GET/POST, jadi PUT di-spoofing --}}
                        @method('PUT')
                        @include('products_client._form-fields', ['product' => $product])

                        <div class="ui-form-actions">
                            <button type="submit" class="ui-btn ui-btn-primary">Update ke API</button>
                            <a href="{{ route('client.products.index') }}" class="ui-btn ui-btn-ghost">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
