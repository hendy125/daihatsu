@extends('layouts.admin')
@section('heading', $person->exists ? 'Edit profil: '.$person->name : 'Tambah profil sales')
@section('subtitle', 'Isi data sales. Nomor WhatsApp dipakai pada tombol chat di kartu sales ini.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('admin.sales.index') }}">&larr; Kembali ke daftar</a>@endsection
@section('content')
<form method="post" enctype="multipart/form-data" class="form" action="{{ $person->exists ? route('admin.sales.update', $person) : route('admin.sales.store') }}">
    @csrf
    @if ($person->exists) @method('put') @endif

    <section class="adm-card form">
        <h2>1. Data sales</h2>
        <div class="form-cols">
            <div class="fld"><label for="name">Nama <span class="req">*</span></label><input id="name" name="name" value="{{ old('name', $person->name) }}" required maxlength="100"></div>
            <div class="fld"><label for="title">Jabatan</label><input id="title" name="title" value="{{ old('title', $person->title ?? 'Sales Executive Daihatsu') }}" maxlength="100"></div>
        </div>
        <div class="fld"><label for="phone">Nomor WhatsApp <span class="req">*</span></label><input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone', $person->phone) }}" required placeholder="0812-3456-7890"><small class="hint">Boleh diawali 0 atau 62. Tombol WhatsApp otomatis memakai format internasional.</small></div>
        <div class="fld"><label for="bio">Perkenalan singkat</label><textarea id="bio" name="bio" rows="3" maxlength="1000">{{ old('bio', $person->bio) }}</textarea><small class="hint">Tampil di kartu sales.</small></div>
        <div class="form-cols">
            <div class="fld"><label for="instagram">Instagram (opsional)</label><input id="instagram" name="instagram" value="{{ old('instagram', $person->instagram) }}" placeholder="username"><small class="hint">Username saja, atau tempel tautan profilnya.</small></div>
            <div class="fld"><label for="tiktok">TikTok (opsional)</label><input id="tiktok" name="tiktok" value="{{ old('tiktok', $person->tiktok) }}" placeholder="username"></div>
        </div>
    </section>

    <section class="adm-card form">
        <h2>2. Foto & tampilan</h2>
        <div class="fld">
            <label for="photo">Foto profil</label>
            @if ($person->photoUrl())
                <img class="preview" src="{{ $person->photoUrl() }}" alt="Foto saat ini">
                <label class="check"><input type="checkbox" name="remove_photo" value="1"> Hapus foto</label>
            @endif
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            <small class="hint">Disarankan foto persegi dengan wajah di tengah. Jika kosong, tampil inisial nama.</small>
        </div>
        <div class="form-cols"><div class="fld"><label for="sort">Urutan</label><input id="sort" type="number" name="sort" min="0" value="{{ old('sort', $person->sort) }}"><small class="hint">Angka kecil tampil lebih dulu.</small></div></div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $person->is_active))><span><b>Tampilkan di situs</b><small class="hint">Matikan untuk menyembunyikan sementara.</small></span></label>
    </section>

    <div class="actionbar"><button class="btn">Simpan</button><a class="btn btn-outline" href="{{ route('admin.sales.index') }}">Batal</a></div>
</form>
@endsection
