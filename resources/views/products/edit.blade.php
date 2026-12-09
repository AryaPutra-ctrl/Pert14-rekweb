<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Edit Produk') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Ubah Data Produk</h3>
                        <p class="ui-sub">Perbarui data produk, gambar boleh dikosongkan jika tidak diganti.</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="ui-btn ui-btn-ghost">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Kembali
                    </a>
                </div>

                <div class="ui-card-body">
                    {{-- enctype multipart/form-data wajib untuk upload file --}}
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="ui-field">
                            <label for="category_id" class="ui-label">Kategori</label>
                            <select id="category_id" name="category_id" class="ui-select @error('category_id') is-invalid @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="ui-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="ui-field">
                            <label for="title" class="ui-label">Nama Produk</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $product->title) }}"
                                   class="ui-input @error('title') is-invalid @enderror">
                            @error('title')
                                <p class="ui-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="ui-field">
                            <label for="description" class="ui-label">Deskripsi</label>
                            <input type="text" id="description" name="description" value="{{ old('description', $product->description) }}"
                                   class="ui-input @error('description') is-invalid @enderror">
                            @error('description')
                                <p class="ui-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="ui-grid">
                            <div class="ui-field">
                                <label for="price" class="ui-label">Harga (Rp)</label>
                                <div class="ui-input-group">
                                    <span class="ui-input-prefix">Rp</span>
                                    <input type="text" inputmode="numeric" autocomplete="off" placeholder="0" data-money id="price" name="price" value="{{ old('price', (int) round($product->price)) }}"
                                           class="ui-input @error('price') is-invalid @enderror">
                                </div>
                                <p class="ui-hint ui-preview" data-money-preview>Masukkan harga dalam rupiah.</p>
                                @error('price')
                                    <p class="ui-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="ui-field">
                                <label for="stock" class="ui-label">Stok</label>
                                <input type="number" min="0" step="1" placeholder="0" id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                                       class="ui-input @error('stock') is-invalid @enderror">
                                @error('stock')
                                    <p class="ui-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="ui-field">
                            <label for="image" class="ui-label">Gambar Produk</label>
                            @include('products._image-upload', ['current' => $product->image ? asset('storage/' . $product->image) : null])
                        </div>

                        <div class="ui-form-actions">
                            <button type="submit" class="ui-btn ui-btn-primary">Perbarui Produk</button>
                            <a href="{{ route('products.index') }}" class="ui-btn ui-btn-ghost">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
