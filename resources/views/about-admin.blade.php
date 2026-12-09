@extends('layouts.master')

@section('header')
    <h2 class="ui-head-title">{{ __('About Admin') }}</h2>

@endsection

@section('content')
    {{-- Sama seperti halaman lain (Produk, Dashboard): memuat ui.css & ui.js agar navbar tampil seragam --}}
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <script src="{{ asset('js/ui.js') }}" defer></script>

<style>
  .about-admin {
    --bg: #f3f4f6;
    --card: #ffffff;
    --ink: #0a0a0a;
    --muted: #6b6b6b;
    --line: #e5e5e5;
    --navy: #0a0a0a;
    --navy-dark: #0a0a0a;
    --chip-bg: #efefef;
    --chip-ink: #0a0a0a;
    --gold: #0a0a0a;
  }
  .about-admin, .about-admin * { box-sizing: border-box; }
  .about-admin { background: var(--bg); padding: 40px 16px; }
  .about-admin .card {
    max-width: 1032px;
    margin: 0 auto;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, .08);
  }
  .about-admin .cover {
    height: 136px;
    background: #000;
  }
  .about-admin .head {
    position: relative;
    padding: 0 28px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
  }
  .about-admin .who { display: flex; gap: 20px; align-items: flex-start; }
  .about-admin .avatar {
    width: 116px; height: 116px;
    margin-top: -52px;
    border-radius: 50%;
    border: 4px solid #fff;
    background: var(--navy);
    color: #fff;
    font-weight: 800; font-size: 36px;
    display: grid; place-items: center;
    overflow: hidden;
    flex: none;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .2);
  }
  .about-admin .avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .about-admin .who h1 {
    margin: 8px 0 4px;
    font-size: 26px; font-weight: 800; letter-spacing: -.02em;
    color: var(--navy-dark);
  }
  .about-admin .who .mail { margin: 0; color: var(--muted); font-size: 15px; }
  .about-admin .btn {
    margin-top: 9px;
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 20px;
    background: var(--navy); color: #fff;
    border-radius: 8px;
    font: 600 14px/1 inherit; font-family: inherit;
    text-decoration: none;
    box-shadow: 0 2px 6px rgba(0, 0, 0, .25);
  }
  .about-admin .btn svg { width: 14px; height: 14px; }
  .about-admin .chips { padding: 22px 28px 0; display: flex; flex-wrap: wrap; gap: 10px; }
  .about-admin .chip {
    background: var(--chip-bg); color: var(--chip-ink);
    padding: 8px 14px; border-radius: 999px;
    font-size: 13.5px; font-weight: 600;
  }
  .about-admin .grid {
    padding: 30px 28px 32px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    column-gap: 38px;
  }
  .about-admin .field { padding: 12px 0 14px; border-bottom: 1px solid var(--line); }
  .about-admin .field span { display: block; font-size: 13.5px; color: var(--muted); margin-bottom: 4px; }
  .about-admin .field strong { font-size: 18px; font-weight: 500; }
  @media (max-width: 720px) {
    .about-admin .head { flex-direction: column; }
    .about-admin .btn { margin: 0 0 16px; }
    .about-admin .grid { grid-template-columns: 1fr; }
    .about-admin .who { flex-direction: column; gap: 4px; }
  }
  .about-admin .btn { border: 0; cursor: pointer; transition: background .15s; }
  .about-admin .btn:hover { background: #262626; }
  .about-admin .btn:focus-visible { outline: 2px solid #000; outline-offset: 2px; }
  .about-admin .flash { margin: 18px 28px 0; padding: 10px 14px; border-radius: 8px; background: #e8f6ee; color: #166534; font-size: 14px; font-weight: 600; }
  .about-admin .edit-panel { margin: 22px 28px 0; padding: 20px; border: 1px solid var(--line); border-radius: 12px; background: #fafafa; }
  .about-admin .edit-panel[hidden] { display: none; }
  .about-admin .edit-panel h2 { margin: 0 0 14px; font-size: 16px; font-weight: 800; color: var(--navy-dark); }
  .about-admin .edit-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .about-admin .edit-panel label { display: block; font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
  .about-admin .edit-panel input { width: 100%; height: 42px; padding: 0 12px; border: 1px solid #d4d4d4; border-radius: 8px; font: inherit; font-size: 14px; background: #fff; }
  .about-admin .edit-panel input:focus { outline: 2px solid rgba(0, 0, 0, .2); border-color: var(--navy); }
  .about-admin .edit-panel input.is-invalid { border-color: #dc2626; }
  .about-admin .edit-panel .err { margin: 6px 0 0; font-size: 12.5px; color: #dc2626; }
  .about-admin .edit-actions { display: flex; gap: 10px; margin-top: 18px; }
  .about-admin .edit-actions button { height: 40px; padding: 0 18px; border-radius: 8px; font: 600 14px/1 inherit; font-family: inherit; cursor: pointer; }
  .about-admin .edit-actions .save { background: var(--navy); color: #fff; border: 0; }
  .about-admin .edit-actions .save:hover { background: #262626; }
  .about-admin .edit-actions .cancel { background: #fff; color: var(--ink); border: 1px solid #d4d4d4; }
  @media (max-width: 720px) { .about-admin .edit-grid { grid-template-columns: 1fr; } }
  .about-admin .photo-row { display: flex; gap: 18px; align-items: center; margin-bottom: 18px; padding-bottom: 18px; border-bottom: 1px solid var(--line); }
  .about-admin .photo-preview { width: 84px; height: 84px; border-radius: 50%; background: var(--navy); color: #fff; font-weight: 800; font-size: 26px; display: grid; place-items: center; overflow: hidden; flex: none; border: 3px solid #fff; box-shadow: 0 1px 6px rgba(15,23,42,.2); }
  .about-admin .photo-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .about-admin .photo-ctrl { min-width: 0; }
  .about-admin .photo-ctrl input[type=file] { height: auto; padding: 8px; font-size: 13px; }
  .about-admin .photo-ctrl .hint { margin: 6px 0 0; font-size: 12.5px; color: var(--muted); }
  .about-admin .photo-ctrl .check { display: flex; align-items: center; gap: 8px; margin: 8px 0 0; font-weight: 500; color: #b91c1c; cursor: pointer; }
  .about-admin .photo-ctrl .check input { width: auto; height: auto; }
</style>

<div class="about-admin">
<div class="card">
  <div class="cover"></div>

  <div class="head">
    <div class="who">
      {{-- Foto profil dari database; jika belum ada, tampil inisial. --}}
      <div class="avatar" id="avatar-main">
        @if ($profile->foto_url)
          <img src="{{ $profile->foto_url }}" alt="Foto {{ $profile->nama_lengkap }}">
        @else
          {{ $profile->inisial }}
        @endif
      </div>
      <div>
        <h1>{{ $profile->nama_lengkap }}</h1>
        <p class="mail">{{ $admin->email }}</p>
      </div>
    </div>

    {{-- Hanya Admin yang bisa mengubah profil --}}
    @if (auth()->user()->role === 'admin')
      <button type="button" class="btn" id="btn-edit-profil" aria-expanded="false" aria-controls="edit-panel">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.943L6 18l1.229-4.414A4 4 0 018 12.172L9 13z"/></svg>
        Edit Profil
      </button>
    @endif
  </div>

  @if (session('status') === 'profile-updated')
    <div class="flash">Profil berhasil disimpan.</div>
  @endif

  @if (auth()->user()->role === 'admin')
    <div class="edit-panel" id="edit-panel" @unless ($errors->any()) hidden @endunless>
      <h2>Edit Profil</h2>
      <form method="POST" action="{{ route('about-admin.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="photo-row">
          <div class="photo-preview" id="photo-preview">
            @if ($profile->foto_url)
              <img src="{{ $profile->foto_url }}" alt="Foto saat ini">
            @else
              <span>{{ $profile->inisial }}</span>
            @endif
          </div>
          <div class="photo-ctrl">
            <label for="ap-foto">Foto Profil</label>
            <input id="ap-foto" name="foto" type="file" accept="image/png,image/jpeg,image/webp" class="@error('foto') is-invalid @enderror">
            <p class="hint">JPG, PNG, atau WEBP &middot; maks. 2 MB</p>
            @error('foto') <p class="err">{{ $message }}</p> @enderror
            @if ($profile->foto)
              <label class="check"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto saat ini</label>
            @endif
          </div>
        </div>
        <div class="edit-grid">
          <div>
            <label for="ap-nama_lengkap">Nama Lengkap</label>
            <input id="ap-nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap', $profile->nama_lengkap) }}" required class="@error('nama_lengkap') is-invalid @enderror">
            @error('nama_lengkap') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-nim">NIM</label>
            <input id="ap-nim" name="nim" type="text" value="{{ old('nim', $profile->nim) }}" required class="@error('nim') is-invalid @enderror">
            @error('nim') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-prodi">Program Studi</label>
            <input id="ap-prodi" name="prodi" type="text" value="{{ old('prodi', $profile->prodi) }}" required class="@error('prodi') is-invalid @enderror">
            @error('prodi') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-tempat_tgl_lahir">Tempat/Tgl Lahir</label>
            <input id="ap-tempat_tgl_lahir" name="tempat_tgl_lahir" type="text" value="{{ old('tempat_tgl_lahir', $profile->tempat_tgl_lahir) }}" required class="@error('tempat_tgl_lahir') is-invalid @enderror">
            @error('tempat_tgl_lahir') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-email">Email</label>
            <input id="ap-email" name="email" type="email" value="{{ old('email', $admin->email) }}" required class="@error('email') is-invalid @enderror">
            @error('email') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-no_telp">No. Telp</label>
            <input id="ap-no_telp" name="no_telp" type="text" value="{{ old('no_telp', $profile->no_telp) }}" required class="@error('no_telp') is-invalid @enderror">
            @error('no_telp') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-kelas">Kelas</label>
            <input id="ap-kelas" name="kelas" type="text" value="{{ old('kelas', $profile->kelas) }}" required class="@error('kelas') is-invalid @enderror">
            @error('kelas') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-fakultas">Fakultas</label>
            <input id="ap-fakultas" name="fakultas" type="text" value="{{ old('fakultas', $profile->fakultas) }}" required class="@error('fakultas') is-invalid @enderror">
            @error('fakultas') <p class="err">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="ap-name">Nama Akun</label>
            <input id="ap-name" name="name" type="text" value="{{ old('name', $admin->name) }}" required class="@error('name') is-invalid @enderror">
            @error('name') <p class="err">{{ $message }}</p> @enderror
          </div>
        </div>
        <div class="edit-actions">
          <button type="submit" class="save">Simpan</button>
          <button type="button" class="cancel" id="btn-cancel-profil">Batal</button>
        </div>
      </form>
    </div>
  @endif

  <div class="chips">
    <span class="chip">NIM : {{ $profile->nim }}</span>
    <span class="chip">Kelas : {{ $profile->kelas }}</span>
    <span class="chip">{{ $profile->prodi }}</span>
  </div>

  <div class="grid">
    <div class="field"><span>Nama Lengkap</span><strong>{{ $profile->nama_lengkap }}</strong></div>
    <div class="field"><span>NIM</span><strong>{{ $profile->nim }}</strong></div>

    <div class="field"><span>Program Studi</span><strong>{{ $profile->prodi }}</strong></div>
    <div class="field"><span>Tempat/Tgl Lahir</span><strong>{{ $profile->tempat_tgl_lahir }}</strong></div>

    <div class="field"><span>Email</span><strong>{{ $admin->email }}</strong></div>
    <div class="field"><span>No. Telp</span><strong>{{ $profile->no_telp }}</strong></div>

    <div class="field"><span>Kelas</span><strong>{{ $profile->kelas }}</strong></div>
    <div class="field"><span>Fakultas</span><strong>{{ $profile->fakultas }}</strong></div>

    <div class="field"><span>Nama Akun</span><strong>{{ $admin->name }}</strong></div>
  </div>
</div>
</div>

<script>
  (function () {
    var btn = document.getElementById('btn-edit-profil');
    var panel = document.getElementById('edit-panel');
    var cancel = document.getElementById('btn-cancel-profil');
    if (!btn || !panel) return;
    function toggle(show) {
      panel.hidden = !show;
      btn.setAttribute('aria-expanded', show ? 'true' : 'false');
      if (show) { panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); document.getElementById('ap-nama_lengkap').focus(); }
    }
    btn.addEventListener('click', function () { toggle(panel.hidden); });
    if (cancel) cancel.addEventListener('click', function () { toggle(false); });
    var foto = document.getElementById('ap-foto');
    if (foto) foto.addEventListener('change', function () {
      var f = foto.files[0], box = document.getElementById('photo-preview');
      if (!f) return;
      if (f.size > 2 * 1024 * 1024) { alert('Ukuran foto maksimal 2 MB.'); foto.value = ''; return; }
      box.innerHTML = '';
      var img = document.createElement('img'); img.src = URL.createObjectURL(f); img.alt = 'Pratinjau foto'; box.appendChild(img);
    });
  })();
</script>
@endsection
