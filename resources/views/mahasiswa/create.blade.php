<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Tambah Data Mahasiswa') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Mahasiswa Baru</h3>
                        <p class="ui-sub">Isi data mahasiswa di bawah ini lalu simpan.</p>
                    </div>
                    <a href="{{ route('mahasiswa.index') }}" class="ui-btn ui-btn-ghost">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Kembali
                    </a>
                </div>

                <div class="ui-card-body">
                    <form action="{{ route('mahasiswa.store') }}" method="POST">
                        @csrf

                        <div class="ui-grid">
                            <div class="ui-field">
                                <label for="nim" class="ui-label">NIM</label>
                                <input type="text" id="nim" name="nim"
                                       value="{{ old('nim') }}"
                                       placeholder="Contoh: 2021001"
                                       class="ui-input @error('nim') is-invalid @enderror"
                                       autofocus>
                                @error('nim')
                                    <p class="ui-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="ui-field">
                                <label for="nama" class="ui-label">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama"
                                       value="{{ old('nama') }}"
                                       placeholder="Contoh: Ahmad Fadli"
                                       class="ui-input @error('nama') is-invalid @enderror">
                                @error('nama')
                                    <p class="ui-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="ui-field">
                            <label for="jurusan" class="ui-label">Program Studi / Jurusan</label>
                            <input type="text" id="jurusan" name="jurusan"
                                   value="{{ old('jurusan') }}"
                                   placeholder="Contoh: Sistem Informasi"
                                   class="ui-input @error('jurusan') is-invalid @enderror">
                            @error('jurusan')
                                <p class="ui-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="ui-form-actions">
                            <button type="submit" class="ui-btn ui-btn-primary">Simpan Data</button>
                            <a href="{{ route('mahasiswa.index') }}" class="ui-btn ui-btn-ghost">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
