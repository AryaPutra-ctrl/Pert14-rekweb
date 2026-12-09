<section>
    <header>
        <h3 class="ui-title" style="color:var(--ui-bad);">Hapus akun</h3>
        <p class="ui-sub">Setelah akun dihapus, seluruh data dan sumber dayanya hilang permanen. Unduh data yang ingin Anda simpan sebelum melanjutkan.</p>
    </header>

    <button type="button" class="ui-btn ui-btn-danger" style="margin-top:1.25rem;"
            x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        Hapus akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" style="padding:1.6rem;font-family:var(--ui-font);">
            @csrf
            @method('delete')

            <h3 class="ui-title">Hapus akun ini?</h3>
            <p class="ui-sub" style="line-height:1.55;">
                Seluruh data akun akan dihapus permanen. Masukkan kata sandi untuk mengonfirmasi.
            </p>

            <div class="ui-field" style="margin-top:1.1rem;margin-bottom:0;">
                <label for="password" class="ui-label" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Kata sandi</label>
                <input id="password" name="password" type="password" placeholder="Kata sandi"
                       class="ui-input @if ($errors->userDeletion->has('password')) is-invalid @endif">
                @if ($errors->userDeletion->has('password'))
                    <p class="ui-error">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>

            <div class="ui-dialog-actions">
                <button type="button" class="ui-btn ui-btn-ghost" x-on:click="$dispatch('close')">Batal</button>
                <button type="submit" class="ui-btn ui-btn-solid-danger">Hapus akun</button>
            </div>
        </form>
    </x-modal>
</section>
