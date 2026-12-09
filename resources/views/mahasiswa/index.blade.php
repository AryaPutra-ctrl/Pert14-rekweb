@php
    $totalMhs    = $mahasiswa->count();
    $jurusanList = $mahasiswa->pluck('jurusan')->filter()->unique()->sort()->values();
    $topJurusan  = $mahasiswa->groupBy('jurusan')->sortByDesc(fn ($g) => $g->count())->first();
    $isAdmin     = Auth::check() && Auth::user()->role === 'admin';
    $kolom       = $isAdmin ? 6 : 5;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Daftar Mahasiswa') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-container">

            {{-- Pesan sukses: hilang otomatis --}}
            @if (session('success'))
                <div class="ui-toast" role="status">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                    <button type="button" data-close aria-label="Tutup">&times;</button>
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="ui-stats">
                <div class="ui-stat">
                    <p class="ui-stat-label">Total mahasiswa</p>
                    <p class="ui-stat-value" data-count="{{ $totalMhs }}">{{ number_format($totalMhs, 0, ',', '.') }}</p>
                    <span class="ui-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.36-1.86M17 20H7m10 0v-2M7 20H2v-2a3 3 0 0 1 5.36-1.86M7 20v-2m0 0a5 5 0 0 1 9.29 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></svg></span>
                </div>
                <div class="ui-stat">
                    <p class="ui-stat-label">Program studi</p>
                    <p class="ui-stat-value" data-count="{{ $jurusanList->count() }}">{{ $jurusanList->count() }}</p>
                    <span class="ui-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14 21 9l-9-5-9 5 9 5zm0 0v7m-6-8.5V17c0 1 2.7 2 6 2s6-1 6-2v-4.5"/></svg></span>
                </div>
                <div class="ui-stat">
                    <p class="ui-stat-label">Prodi terbanyak</p>
                    <p class="ui-stat-value is-text">{{ $topJurusan ? $topJurusan->first()->jurusan : '-' }}</p>
                    @if ($topJurusan)
                        <p class="ui-stat-note">{{ $topJurusan->count() }} mahasiswa</p>
                    @endif
                    <span class="ui-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg></span>
                </div>
            </div>

            <div class="ui-card" data-table>
                <div class="ui-card-head">
                    <div>
                        <h3 class="ui-title">Data Mahasiswa</h3>
                        <p class="ui-sub">
                            {{ $isAdmin ? 'Cari, urutkan, atau kelola data produk.' : 'Cari dan lihat data mahasiswa terdaftar.' }}
                        </p>
                    </div>
                    @if($isAdmin)
                        <a href="{{ route('mahasiswa.create') }}" class="ui-btn ui-btn-primary">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah Mahasiswa
                        </a>
                    @endif
                </div>

                @if ($totalMhs > 0)
                    <div class="ui-toolbar">
                        <div class="ui-search">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0z"/></svg>
                            <input type="search" class="ui-input" data-search placeholder="Cari NIM, nama, atau prodi" aria-label="Cari mahasiswa" autocomplete="off">
                            <span class="ui-kbd" aria-hidden="true">/</span>
                        </div>
                        @if ($jurusanList->count() > 1)
                            <select class="ui-select" data-filter-select aria-label="Filter program studi">
                                <option value="">Semua prodi</option>
                                @foreach ($jurusanList as $jur)
                                    <option value="{{ $jur }}">{{ $jur }}</option>
                                @endforeach
                            </select>
                        @endif
                        <span class="ui-result" data-result-label aria-live="polite">{{ $totalMhs }} data</span>
                    </div>
                @endif

                <div class="ui-table-wrap">
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th class="ui-center" style="width:60px;">No</th>
                                <th data-sort="nim">NIM</th>
                                <th data-sort="nama">Nama</th>
                                <th data-sort="jurusan">Jurusan</th>
                                @if ($isAdmin)
                                    <th class="ui-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mahasiswa as $mhs)
                                @php
                                    $ini  = collect(preg_split('/\s+/', trim($mhs->nama)))->filter()->take(2)
                                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                                    $tone = crc32($mhs->nama) % 5;
                                @endphp
                                <tr data-row style="--i:{{ $loop->index }}"
                                    data-text="{{ mb_strtolower($mhs->nim . ' ' . $mhs->nama . ' ' . $mhs->jurusan) }}"
                                    data-group="{{ $mhs->jurusan }}">
                                    <td class="ui-center ui-num" data-no>{{ $loop->iteration }}</td>
                                    <td class="ui-nim">{{ $mhs->nim }}</td>
                                    <td data-value="{{ $mhs->nama }}">
                                        <div class="ui-person">
                                            <span class="ui-avatar ui-avatar-sm tone-{{ $tone }}" aria-hidden="true">{{ $ini }}</span>
                                            <span class="ui-name">{{ $mhs->nama }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $mhs->jurusan }}</td>
                                    @if ($isAdmin)
                                        <td>
                                            <div class="ui-actions">
                                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="ui-btn ui-btn-warning">
                                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.943L6 18l1.229-4.414A4 4 0 018 12.172L9 13z"/></svg>
                                                    Edit
                                                </a>

                                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST"
                                                    data-confirm
                                                    data-confirm-title="Hapus data mahasiswa?"
                                                    data-confirm-text="Data {{ $mhs->nama }} akan dihapus permanen dan tidak bisa dikembalikan."
                                                    data-confirm-label="Hapus data">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ui-btn ui-btn-danger">
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="ui-empty">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <strong>Belum ada data mahasiswa</strong>
                                            @if ($isAdmin)
                                                Tambahkan mahasiswa pertama untuk mulai mengelola data.
                                                <a href="{{ route('mahasiswa.create') }}" class="ui-btn ui-btn-primary">Tambah Mahasiswa</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                            <tr data-no-match hidden>
                                <td colspan="5">
                                    <div class="ui-empty">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0z"/></svg>
                                        <strong>Tidak ada hasil yang cocok</strong>
                                        Coba kata kunci lain atau pilih "Semua prodi".
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
