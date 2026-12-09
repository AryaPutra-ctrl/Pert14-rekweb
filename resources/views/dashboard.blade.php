@extends('layouts.master')

@php
    // Identitas mengikuti akun yang sedang login (nama, email, role).
    $authUser = auth()->user();
    $isAdmin  = $authUser?->role === 'admin';

    $student = [
        'name'   => $authUser?->name ?? 'Pengguna',
        'badges' => [
            'Email'      => $authUser?->email,
            'Role'       => strtoupper($authUser?->role ?? 'user'),
            'Matakuliah' => 'Rekayasa Web',
        ],
    ];

    $initials = collect(explode(' ', $student['name']))
        ->filter()
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

@section('header')
    <h2 class="ui-head-title">{{ __('Dashboard') }}</h2>
@endsection

@section('content')
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="dash">
        <div class="dash-wrap">

            {{-- Hero: identitas mahasiswa + ilustrasi --}}
            <main class="dash-hero">
                <section class="dash-id">
                    <p class="dash-greeting"><span data-greeting>Selamat datang</span>, Selamat Datang Pada Website Mahasiswa Sistem Informasi</p>

                    <div class="dash-person">
                        <div class="student-avatar" aria-hidden="true">{{ $initials }}</div>
                        <h1 class="student-name">{{ $student['name'] }}</h1>
                    </div>

                    <div class="info-badges-col">
                        @foreach ($student['badges'] as $label => $value)
                            <span class="info-badge"><span class="info-dot"></span>{{ $label }} : {{ $value }}</span>
                        @endforeach
                    </div>

                    <div class="gold-divider"></div>

                    <div class="dash-clock" data-clock>
                        <span class="dash-clock-time" data-clock-time></span>
                        <span class="dash-clock-date" data-clock-date></span>
                    </div>
                </section>

                <aside class="gold-panel-bg" aria-hidden="true">
                    <x-dashboard.brand-art />
                </aside>
            </main>

            {{-- Menu cepat --}}
            <h2 class="dash-section-title">Menu cepat</h2>
            <nav class="dash-links" aria-label="Menu cepat">
                <a href="{{ route('mahasiswa.index') }}" class="dash-link">
                    <div class="dash-link-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.36-1.86M17 20H7m10 0v-2c0-.66-.13-1.28-.36-1.86M7 20H2v-2a3 3 0 0 1 5.36-1.86M7 20v-2c0-.66.13-1.28.36-1.86m0 0a5 5 0 0 1 9.29 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></svg></div>
                    <strong>Data Mahasiswa</strong>
                    <span>Lihat, cari, dan kelola daftar mahasiswa.</span>
                    <em>Buka daftar</em>
                </a>

                <a href="{{ route('products.index') }}" class="dash-link">
                    <div class="dash-link-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m20 7-8-4-8 4m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></div>
                    <strong>Data Product</strong>
                    <span>{{ $isAdmin ? 'Kelola harga dan stok produk dalam satu tempat.' : 'Lihat harga dan stok produk.' }}</span>
                    <em>Buka daftar</em>
                </a>

                <a href="{{ route('about-admin') }}" class="dash-link">
                    <div class="dash-link-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/></svg></div>
                    <strong>About Admin</strong>
                    <span>Kenali admin pengelola website ini.</span>
                    <em>Buka profil</em>
                </a>

                {{-- Hanya Admin yang bisa mengubah profil akun --}}
                @if ($isAdmin)
                    <a href="{{ route('profile.edit') }}" class="dash-link">
                        <div class="dash-link-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/></svg></div>
                        <strong>Profil Akun</strong>
                        <span>Perbarui nama, email, dan password akun Anda.</span>
                        <em>Buka profil</em>
                    </a>
                @endif
            </nav>

            <p class="dash-foot">Laravel v{{ app()->version() }}</p>
        </div>
    </div>
@endsection
