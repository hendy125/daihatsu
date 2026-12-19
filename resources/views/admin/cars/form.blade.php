@extends('layouts.admin')
@section('heading', $car->exists ? 'Edit unit: '.$car->name : 'Tambah unit baru')
@section('subtitle', 'Isi informasi mobil, daftar tipe dan harga OTR, lalu foto. Perubahan langsung tampil di situs setelah disimpan.')
@section('actions')
    <a class="btn btn-outline btn-sm" href="{{ route('admin.cars.index') }}">&larr; Kembali ke daftar</a>
    @if ($car->exists)<a class="btn btn-outline btn-sm" href="{{ route('car', $car->slug) }}" target="_blank" rel="noopener">Lihat di situs</a>@endif
@endsection
@section('content')
<form method="post" enctype="multipart/form-data" class="form" action="{{ $car->exists ? route('admin.cars.update', $car) : route('admin.cars.store') }}">
    @csrf
    @if ($car->exists) @method('put') @endif

    <section class="adm-card form">
        <h2>1. Informasi unit</h2>
        <p class="hint">Nama dan penjelasan singkat mobil.</p>
        <div class="form-cols">
            <div class="fld"><label for="name">Nama unit <span class="req">*</span></label><input id="name" name="name" value="{{ old('name', $car->name) }}" required><small class="hint">Contoh: Xenia, Ayla, Gran Max Pick Up.</small></div>
            <div class="fld"><label for="category">Kategori</label>
                <select id="category" name="category">
                    @foreach (categories() as $key => $label)<option value="{{ $key }}" @selected(old('category', $car->category) === $key)>{{ $label }}</option>@endforeach
                </select>
                <small class="hint">Dipakai untuk filter di halaman Produk.</small></div>
        </div>
        <div class="fld"><label for="tagline">Tagline</label><input id="tagline" name="tagline" value="{{ old('tagline', $car->tagline) }}"><small class="hint">Kalimat pendek di bawah nama mobil. Contoh: "MPV keluarga 7 penumpang".</small></div>
        <div class="fld"><label for="description">Deskripsi</label><textarea id="description" name="description" rows="3">{{ old('description', $car->description) }}</textarea><small class="hint">Tampil di halaman detail unit.</small></div>
        <div class="fld"><label for="specs">Spesifikasi</label><textarea id="specs" name="specs" rows="4" placeholder="Mesin: 1.3L bensin&#10;Kapasitas: 7 penumpang">{{ old('specs', $car->specs) }}</textarea><small class="hint">Satu baris satu spesifikasi, format <b>Label: Nilai</b>.</small></div>
    </section>

    <section class="adm-card form">
        <h2>2. Tampilan di situs</h2>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $car->is_active))><span><b>Tampilkan di situs</b><small class="hint">Matikan untuk menyembunyikan unit tanpa menghapusnya.</small></span></label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $car->is_featured))><span><b>Jadikan unit unggulan</b><small class="hint">Tampil di bagian "Unit Unggulan" pada beranda.</small></span></label>
        <div class="fld" style="max-width:240px"><label for="sort">Urutan tampil</label><input id="sort" type="number" name="sort" min="0" value="{{ old('sort', $car->sort ?? 0) }}"><small class="hint">Angka kecil tampil lebih dulu.</small></div>
    </section>

    <section class="adm-card form">
        <h2>3. Tipe & harga OTR Bandung</h2>
        <p class="hint">Isi harga dengan angka, boleh memakai titik (mis. 240.250.000). Untuk menghapus satu tipe, centang <b>Hapus</b> lalu Simpan.</p>
        <div class="variant-head"><span>Nama tipe</span><span>Harga OTR (Rp)</span><span></span></div>
        <div id="variants">
            @foreach ($car->variants as $v)
                <div class="variant">
                    <input name="variants[v{{ $v->id }}][name]" value="{{ old("variants.v{$v->id}.name", $v->name) }}" aria-label="Nama tipe">
                    <input name="variants[v{{ $v->id }}][price]" value="{{ old("variants.v{$v->id}.price", number_format($v->price, 0, ',', '.')) }}" inputmode="numeric" aria-label="Harga">
                    <label class="check"><input type="checkbox" name="variants[v{{ $v->id }}][delete]" value="1"> Hapus</label>
                </div>
            @endforeach
        </div>
        <template id="variant-row">
            <div class="variant">
                <input name="variants[__KEY__][name]" placeholder="Nama tipe, mis. 1.2 R MT" aria-label="Nama tipe">
                <input name="variants[__KEY__][price]" placeholder="Harga OTR" inputmode="numeric" aria-label="Harga">
            </div>
        </template>
        <button type="button" class="btn btn-outline btn-sm" id="add-variant">+ Tambah tipe</button>
    </section>

    <section class="adm-card form">
        <h2>4. Foto</h2>
        <p class="hint">Foto pertama menjadi foto utama di kartu unit. Semua foto otomatis dikompres ke WebP.</p>
        @if ($car->exists && $car->images->isNotEmpty())
            <div class="photo-grid">
                @foreach ($car->images as $image)
                    <figure>
                        <img src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }} {{ $car->name }}">
                        <figcaption>
                            @if ($loop->first)<span class="badge ok">Foto utama</span>
                            @else<button type="submit" form="imgprimary-{{ $image->id }}" class="link">Jadikan utama</button>@endif
                            <button type="submit" form="imgdel-{{ $image->id }}" class="link-danger">Hapus</button>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
        <div class="fld"><label for="photos">Tambah foto baru</label><input id="photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple><small class="hint">JPG, PNG, atau WebP, maksimal 8 MB per foto. Boleh pilih beberapa sekaligus.</small></div>
    </section>

    <div class="actionbar">
        <button class="btn">Simpan</button>
        <a class="btn btn-outline" href="{{ route('admin.cars.index') }}">Batal</a>
        <small class="hint">Perubahan baru tersimpan setelah Anda menekan Simpan.</small>
    </div>
</form>
@if ($car->exists)
    @foreach ($car->images as $image)
        <form id="imgprimary-{{ $image->id }}" method="post" action="{{ route('admin.images.primary', $image) }}">@csrf @method('patch')</form>
        <form id="imgdel-{{ $image->id }}" method="post" action="{{ route('admin.images.destroy', $image) }}" data-confirm="Hapus foto ini?">@csrf @method('delete')</form>
    @endforeach
@endif
@endsection
