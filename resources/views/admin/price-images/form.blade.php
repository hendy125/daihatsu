@extends('layouts.admin')
@section('heading', $image->exists ? 'Edit foto harga' : 'Tambah foto harga')
@section('subtitle', 'Unggah foto price list resmi. Jika daftarnya panjang, pecah menjadi beberapa foto (per halaman) supaya angkanya mudah dibaca.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('admin.price-images.index') }}">&larr; Kembali ke daftar</a>@endsection
@section('content')
<form method="post" enctype="multipart/form-data" class="form" action="{{ $image->exists ? route('admin.price-images.update', $image) : route('admin.price-images.store') }}">
    @csrf
    @if ($image->exists) @method('put') @endif
    <section class="adm-card form">
        <div class="fld"><label for="title">Judul foto <span class="req">*</span></label><input id="title" name="title" value="{{ old('title', $image->title) }}" required maxlength="150"><small class="hint">Tampil sebagai keterangan di bawah foto. Contoh: "Daftar Harga Desember 2026".</small></div>
        <div class="fld">
            <label for="photo">Foto daftar harga @unless ($image->exists)<span class="req">*</span>@endunless</label>
            @if ($image->exists)<img class="preview" src="{{ $image->url() }}" alt="Foto saat ini">@endif
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" @required(! $image->exists)>
            <small class="hint">JPG, PNG, atau WebP, maks. 8 MB. Lebar sampai 2400 px dipertahankan agar angka tetap terbaca.</small>
        </div>
        <div class="form-cols"><div class="fld"><label for="sort">Urutan</label><input id="sort" type="number" name="sort" min="0" value="{{ old('sort', $image->sort) }}"><small class="hint">Angka kecil tampil lebih dulu.</small></div></div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $image->is_active))><span><b>Tampilkan di halaman Harga</b></span></label>
    </section>
    <div class="actionbar"><button class="btn">Simpan</button><a class="btn btn-outline" href="{{ route('admin.price-images.index') }}">Batal</a></div>
</form>
@endsection
