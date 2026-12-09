{{-- Field form bersama untuk create & edit. $product = null saat create.
     Pesan error (@error) berisi pesan validasi dari form client maupun dari server API (422). --}}
<div class="ui-field">
    <label for="title" class="ui-label">Nama Produk</label>
    <input type="text" id="title" name="title" value="{{ old('title', $product['title'] ?? '') }}"
           class="ui-input @error('title') is-invalid @enderror" required>
    @error('title')
        <p class="ui-error">{{ $message }}</p>
    @enderror
</div>

<div class="ui-field">
    <label for="description" class="ui-label">Deskripsi</label>
    <textarea id="description" name="description" rows="3"
              class="ui-input @error('description') is-invalid @enderror">{{ old('description', $product['description'] ?? '') }}</textarea>
    @error('description')
        <p class="ui-error">{{ $message }}</p>
    @enderror
</div>

<div class="ui-grid">
    <div class="ui-field">
        <label for="price" class="ui-label">Harga (Rp)</label>
        <input type="number" min="0" step="any" id="price" name="price" value="{{ old('price', $product['price'] ?? '') }}"
               class="ui-input @error('price') is-invalid @enderror" required>
        @error('price')
            <p class="ui-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="ui-field">
        <label for="stock" class="ui-label">Stok</label>
        <input type="number" min="0" step="1" id="stock" name="stock" value="{{ old('stock', $product['stock'] ?? '') }}"
               class="ui-input @error('stock') is-invalid @enderror" required>
        @error('stock')
            <p class="ui-error">{{ $message }}</p>
        @enderror
    </div>
</div>
