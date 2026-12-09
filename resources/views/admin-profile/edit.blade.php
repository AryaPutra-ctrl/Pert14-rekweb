<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Edit Profil Admin') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container ui-container-sm">
            <div class="ui-card">
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Data Profil</h3>
                        <p class="ui-sub">Ubah data diri lalu simpan.</p>
                    </div>
                    <a href="{{ route('admin-profile.show') }}" class="ui-btn ui-btn-ghost">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Kembali
                    </a>
                </div>

                <div class="ui-card-body">
                    <form action="{{ route('admin-profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Foto --}}
                        <div class="ui-section">
                            <div class="ui-photo-field">
                                @if ($profile?->foto_url)
                                    <img id="fotoPreview" src="{{ $profile->foto_url }}" alt="Foto profil" class="ui-avatar" style="width:96px;height:96px;">
                                @else
                                    <div id="fotoPlaceholder" class="ui-avatar" style="width:96px;height:96px;font-size:2rem;">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                                    <img id="fotoPreview" src="" alt="Foto profil" class="ui-avatar" style="width:96px;height:96px;display:none;">
                                @endif
                                <div>
                                    <label for="foto" class="ui-label">Foto Profil</label>
                                    <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp">
                                    <p class="ui-hint" id="fotoHint">JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                                    @error('foto') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Akun --}}
                        <div class="ui-section">
                            <h4 class="ui-section-title">Akun</h4>
                            <p class="ui-section-sub">Nama yang tampil di aplikasi dan identitas Anda.</p>

                            <div class="ui-grid">
                                <div class="ui-field">
                                    <label for="name" class="ui-label">Nama Akun</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                           class="ui-input @error('name') is-invalid @enderror" required>
                                    @error('name') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="ui-field">
                                    <label for="nama_lengkap" class="ui-label">Nama Lengkap</label>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $profile->nama_lengkap ?? '') }}"
                                           class="ui-input @error('nama_lengkap') is-invalid @enderror" required>
                                    @error('nama_lengkap') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Data pribadi --}}
                        <div class="ui-section">
                            <h4 class="ui-section-title">Data pribadi</h4>
                            <p class="ui-section-sub">Tempat/tanggal lahir dan kontak yang ditampilkan di halaman About.</p>

                            <div class="ui-grid">
                                <div class="ui-field">
                                    <label for="tempat_lahir" class="ui-label">Tempat Lahir</label>
                                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $profile->tempat_lahir ?? '') }}"
                                           class="ui-input @error('tempat_lahir') is-invalid @enderror" required>
                                    @error('tempat_lahir') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="ui-field">
                                    <label for="tanggal_lahir" class="ui-label">Tanggal Lahir</label>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($profile?->tanggal_lahir)->format('Y-m-d')) }}"
                                           class="ui-input @error('tanggal_lahir') is-invalid @enderror" required>
                                    @error('tanggal_lahir') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="ui-field">
                                    <label for="no_telp" class="ui-label">No. Telp</label>
                                    <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $profile->no_telp ?? '') }}"
                                           placeholder="081234567890"
                                           class="ui-input @error('no_telp') is-invalid @enderror" required>
                                    @error('no_telp') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Data akademik --}}
                        <div class="ui-section">
                            <h4 class="ui-section-title">Data akademik</h4>
                            <p class="ui-section-sub">Informasi perkuliahan yang ditampilkan di profil.</p>

                            <div class="ui-grid">
                                <div class="ui-field">
                                    <label for="nim" class="ui-label">NIM</label>
                                    <input type="text" id="nim" name="nim" value="{{ old('nim', $profile->nim ?? '') }}"
                                           class="ui-input @error('nim') is-invalid @enderror" required>
                                    @error('nim') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="ui-field">
                                    <label for="kelas" class="ui-label">Kelas</label>
                                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $profile->kelas ?? '') }}"
                                           class="ui-input @error('kelas') is-invalid @enderror" required>
                                    @error('kelas') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="ui-field">
                                    <label for="prodi" class="ui-label">Program Studi</label>
                                    <input type="text" id="prodi" name="prodi" value="{{ old('prodi', $profile->prodi ?? '') }}"
                                           class="ui-input @error('prodi') is-invalid @enderror" required>
                                    @error('prodi') <p class="ui-error">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="ui-field">
                                <label for="fakultas" class="ui-label">Fakultas</label>
                                <input type="text" id="fakultas" name="fakultas" value="{{ old('fakultas', $profile->fakultas ?? '') }}"
                                       class="ui-input @error('fakultas') is-invalid @enderror" required>
                                @error('fakultas') <p class="ui-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="ui-form-actions">
                            <button type="submit" class="ui-btn ui-btn-primary">Simpan Profil</button>
                            <a href="{{ route('admin-profile.show') }}" class="ui-btn ui-btn-ghost">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Pratinjau foto sebelum disimpan + cek ukuran (maks 2 MB)
        document.getElementById('foto').addEventListener('change', function (e) {
            const file = e.target.files[0];
            const hint = document.getElementById('fotoHint');
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                hint.textContent = 'Ukuran file ' + (file.size / 1048576).toFixed(1) + ' MB, melebihi batas 2 MB. Pilih file lain.';
                hint.className = 'ui-error';
                e.target.value = '';
                return;
            }
            hint.textContent = file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)';
            hint.className = 'ui-hint';

            const img = document.getElementById('fotoPreview');
            const ph = document.getElementById('fotoPlaceholder');
            img.src = URL.createObjectURL(file);
            img.style.display = 'flex';
            if (ph) ph.style.display = 'none';
        });
    </script>
</x-app-layout>
