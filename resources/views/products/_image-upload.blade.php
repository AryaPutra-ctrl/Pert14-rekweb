{{-- Upload gambar produk: drag & drop, pratinjau, validasi ukuran/format.
     Variabel opsional: $current (URL gambar saat ini, untuk halaman edit) --}}
@php $current = $current ?? null; @endphp

<div class="ui-dropzone @error('image') is-invalid @enderror {{ $current ? 'has-image' : '' }}"
     data-dropzone data-max-mb="2" @if ($current) data-current="{{ $current }}" @endif>

    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif" class="ui-dropzone-input" data-dropzone-input>

    {{-- Keadaan kosong --}}
    <label for="image" class="ui-dropzone-empty" data-dropzone-empty>
        <span class="ui-dropzone-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V18a2 2 0 002 2h12a2 2 0 002-2v-1.5M12 4v11m0-11L8 8m4-4l4 4"/></svg>
        </span>
        <span class="ui-dropzone-title"><strong>Klik untuk pilih gambar</strong> atau seret ke sini</span>
        <span class="ui-dropzone-note">JPG, PNG, GIF &middot; maks. 2 MB</span>
    </label>

    {{-- Pratinjau --}}
    <div class="ui-dropzone-preview" data-dropzone-preview hidden>
        <img src="" alt="Pratinjau gambar" data-dropzone-img>
        <div class="ui-dropzone-meta">
            <span class="ui-dropzone-name" data-dropzone-name></span>
            <span class="ui-dropzone-size" data-dropzone-size></span>
            <div class="ui-dropzone-actions">
                <label for="image" class="ui-btn ui-btn-ghost ui-btn-sm">Ganti</label>
                <button type="button" class="ui-btn ui-btn-ghost ui-btn-sm ui-btn-danger-text" data-dropzone-clear>Hapus pilihan</button>
            </div>
        </div>
    </div>
</div>
<p class="ui-error" data-dropzone-error @unless ($errors->has('image')) hidden @endunless>{{ $errors->first('image') }}</p>
