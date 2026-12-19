@extends('layouts.admin')
@section('heading', $banner->exists ? 'Edit banner' : 'Tambah banner baru')
@section('subtitle', 'Unggah foto banner, atur urutan, dan (opsional) tautan tujuan saat banner diklik.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('admin.banners.index') }}">&larr; Kembali ke daftar</a>@endsection
@section('content')
<form method="post" enctype="multipart/form-data" class="form" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
    @csrf
    @if ($banner->exists) @method('put') @endif

    <section class="adm-card form">
        <h2>1. Gambar</h2>
        <div class="fld"><label for="title">Judul <span class="req">*</span></label><input id="title" name="title" value="{{ old('title', $banner->title) }}" required maxlength="150"><small class="hint">Tidak tampil di banner. Dipakai sebagai deskripsi gambar untuk pembaca layar dan mesin pencari.</small></div>
        <div class="fld">
            <label for="photo">Foto banner desktop @unless ($banner->exists)<span class="req">*</span>@endunless</label>
            @if ($banner->exists)<img class="preview" src="{{ $banner->imageUrl() }}" alt="Banner saat ini">@endif
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" @required(! $banner->exists)>
            <small class="hint">Disarankan 1920 × 720 px (rasio 8:3). Letakkan teks di bagian tengah gambar agar tidak terpotong di layar sempit.</small>
        </div>
        <div class="fld">
            <label for="mobile_photo">Foto versi HP (opsional)</label>
            @if ($banner->mobile_image)
                <img class="preview" src="{{ $banner->mobileUrl() }}" alt="Versi HP saat ini">
                <label class="check"><input type="checkbox" name="remove_mobile_photo" value="1"> Hapus versi HP</label>
            @endif
            <input id="mobile_photo" type="file" name="mobile_photo" accept="image/jpeg,image/png,image/webp">
            <small class="hint">Disarankan 900 × 675 px (rasio 4:3). Jika kosong, foto desktop dipotong otomatis di HP.</small>
        </div>
    </section>

    <section class="adm-card form">
        <h2>2. Pengaturan tampil</h2>
        <div class="fld"><label for="link">Tautan saat banner diklik (opsional)</label><input id="link" name="link" value="{{ old('link', $banner->link) }}" placeholder="/promo atau https://wa.me/..."><small class="hint">Gunakan <b>/promo</b> untuk halaman di situs ini, atau alamat lengkap yang diawali https://.</small></div>
        <div class="form-cols">
            <div class="fld"><label for="sort">Urutan</label><input id="sort" type="number" name="sort" min="0" value="{{ old('sort', $banner->sort) }}"><small class="hint">Angka kecil tampil lebih dulu.</small></div>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active))><span><b>Tampilkan di beranda</b><small class="hint">Matikan untuk menyembunyikan sementara.</small></span></label>
    </section>

    <div class="actionbar"><button class="btn">Simpan</button><a class="btn btn-outline" href="{{ route('admin.banners.index') }}">Batal</a></div>
</form>
@endsection
