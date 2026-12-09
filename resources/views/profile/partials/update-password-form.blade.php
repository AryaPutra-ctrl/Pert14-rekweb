<section>
    <header>
        <h3 class="ui-title">Ubah kata sandi</h3>
        <p class="ui-sub">Gunakan kata sandi yang panjang dan acak agar akun tetap aman.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" style="margin-top:1.25rem;">
        @csrf
        @method('put')

        <div class="ui-field">
            <label for="update_password_current_password" class="ui-label">Kata sandi saat ini</label>
            <input id="update_password_current_password" name="current_password" type="password"
                   class="ui-input @if ($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
            @if ($errors->updatePassword->has('current_password'))
                <p class="ui-error">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div class="ui-grid">
            <div class="ui-field">
                <label for="update_password_password" class="ui-label">Kata sandi baru</label>
                <input id="update_password_password" name="password" type="password"
                       class="ui-input @if ($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
                @if ($errors->updatePassword->has('password'))
                    <p class="ui-error">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            <div class="ui-field">
                <label for="update_password_password_confirmation" class="ui-label">Ulangi kata sandi baru</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                       class="ui-input @if ($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password">
                @if ($errors->updatePassword->has('password_confirmation'))
                    <p class="ui-error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                @endif
            </div>
        </div>

        <div class="ui-form-actions" style="margin-top:.5rem;">
            <button type="submit" class="ui-btn ui-btn-primary">Simpan kata sandi</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="ui-saved">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
