<section>
    <header>
        <h3 class="ui-title">Informasi profil</h3>
        <p class="ui-sub">Perbarui nama dan alamat email akun Anda.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" style="margin-top:1.25rem;">
        @csrf
        @method('patch')

        <div class="ui-field">
            <label for="name" class="ui-label">Nama</label>
            <input id="name" name="name" type="text" class="ui-input @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name') <p class="ui-error">{{ $message }}</p> @enderror
        </div>

        <div class="ui-field">
            <label for="email" class="ui-label">Email</label>
            <input id="email" name="email" type="email" class="ui-input @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email') <p class="ui-error">{{ $message }}</p> @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="ui-hint">
                    Alamat email Anda belum terverifikasi.
                    <button form="send-verification" class="ui-btn ui-btn-ghost" style="height:28px;padding:0 .6rem;margin-left:.3rem;">Kirim ulang email verifikasi</button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="ui-saved" style="margin-top:.5rem;">Tautan verifikasi baru telah dikirim ke email Anda.</p>
                @endif
            @endif
        </div>

        <div class="ui-form-actions" style="margin-top:.5rem;">
            <button type="submit" class="ui-btn ui-btn-primary">Simpan perubahan</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="ui-saved">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
