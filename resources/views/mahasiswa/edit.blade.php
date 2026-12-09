<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Edit Data Mahasiswa') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Edit: {{ $mahasiswa->nama }}</h3>
                        <p class="ui-sub">Ubah data mahasiswa lalu perbarui.</p>
                    </div>
                    <a href="{{ route('mahasiswa.index') }}" class="ui-btn ui-btn-ghost">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Kembali
                    </a>
                </div>

                <div class="ui-card-body">
                    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="ui-grid">
                            <div class="ui-field">
                                <label for="nim" class="ui-label">NIM</label>
                                <input type="text" id="nim" name="nim"
                                       value="{{ old('nim', $mahasiswa->nim) }}"
                                       class="ui-input @error('nim') is-invalid @enderror"
                                       required>
                                @error('nim')
                                    <p class="ui-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="ui-field">
                                <label for="nama" class="ui-label">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama"
                                       value="{{ old('nama', $mahasiswa->nama) }}"
                                       class="ui-input @error('nama') is-invalid @enderror"
                                       required>
                                @error('nama')
                                    <p class="ui-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="ui-field">
                            <label for="jurusan" class="ui-label">Program Studi / Jurusan</label>
                            <input type="text" id="jurusan" name="jurusan"
                                   value="{{ old('jurusan', $mahasiswa->jurusan) }}"
                                   class="ui-input @error('jurusan') is-invalid @enderror"
                                   required>
                            @error('jurusan')
                                <p class="ui-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="ui-form-actions">
                            <button type="submit" class="ui-btn ui-btn-primary">Perbarui Data</button>
                            <a href="{{ route('mahasiswa.index') }}" class="ui-btn ui-btn-ghost">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
