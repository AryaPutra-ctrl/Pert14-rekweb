<x-app-layout>
    <x-slot name="header">
        <h2 class="ui-head-title">{{ __('Profil Admin') }}</h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

    <div class="ui-page">
        <div class="ui-controller">

            @if (session('success'))
                <div class="ui-toast" role="status">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                    <button type="button" data-close aria-label="Tutup">&times;</button>
                </div>
            @endif

            <div class="ui-card">
                <div class="ui-cover" aria-hidden="true"></div>

                <div class="ui-profile-top">
                    @if ($profile?->foto_url)
                        <img src="{{ $profile->foto_url }}" alt="Foto {{ $user->name }}" class="ui-avatar">
                    @else
                        <div class="ui-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                    @endif

                    <div class="ui-profile-id" style="position:relative; top:10px;">
                        <h3>{{ $profile->nama_lengkap ?? $user->name }}</h3>
                        <p>{{ $user->email }}</p>
                    </div>

                    <a href="{{ route('admin-profile.edit') }}" class="ui-btn ui-btn-primary">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.943L6 18l1.229-4.414A4 4 0 018 12.172L9 13z"/></svg>
                        Edit Profil
                    </a>
                </div>

                @if ($profile)
                    <div class="ui-tags" style="margin-top:30px;">
                        @if ($profile->nim)<span class="ui-tag">NIM : {{ $profile->nim }}</span>@endif
                        @if ($profile->kelas)<span class="ui-tag">Kelas : {{ $profile->kelas }}</span>@endif
                        @if ($profile->prodi)<span class="ui-tag">{{ $profile->prodi }}</span>@endif
                    </div>
                @endif

                <dl class="ui-info">
                    <div class="ui-info-row"><dt>Nama Lengkap</dt><dd>{{ $profile->nama_lengkap ?? '-' }}</dd></div>
                    <div class="ui-info-row"><dt>NIM</dt><dd class="ui-num">{{ $profile->nim ?? '-' }}</dd></div>
                    <div class="ui-info-row"><dt>Program Studi</dt><dd>{{ $profile->prodi ?? '-' }}</dd></div>
                    <div class="ui-info-row"><dt>Tempat/Tgl Lahir</dt><dd>{{ $profile ? $profile->ttl : '-' }}</dd></div>
                    <div class="ui-info-row"><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div class="ui-info-row"><dt>No. Telp</dt><dd class="ui-num">{{ $profile->no_telp ?? '-' }}</dd></div>
                    <div class="ui-info-row"><dt>Kelas</dt><dd>{{ $profile->kelas ?? '-' }}</dd></div>
                    <div class="ui-info-row"><dt>Fakultas</dt><dd>{{ $profile->fakultas ?? '-' }}</dd></div>
                    <div class="ui-info-row"><dt>Nama Akun</dt><dd>{{ $user->name }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
