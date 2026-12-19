@extends('layouts.admin')
@section('heading', $promo->exists ? 'Edit promo' : 'Tambah promo baru')
@section('subtitle', 'Tulis isi promo, atur periode tayang, dan unggah banner. Promo tampil di beranda dan halaman Promo.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('admin.promos.index') }}">&larr; Kembali ke daftar</a>@endsection
@section('content')
<form method="post" enctype="multipart/form-data" class="form" action="{{ $promo->exists ? route('admin.promos.update', $promo) : route('admin.promos.store') }}">
    @csrf
    @if ($promo->exists) @method('put') @endif

    <section class="adm-card form">
        <h2>1. Isi promo</h2>
        <div class="fld"><label for="title">Judul promo <span class="req">*</span></label><input id="title" name="title" value="{{ old('title', $promo->title) }}" required><small class="hint">Contoh: "Promo Akhir Tahun DP Ringan".</small></div>
        <div class="fld"><label for="summary">Ringkasan <span class="req">*</span></label><input id="summary" name="summary" value="{{ old('summary', $promo->summary) }}" required maxlength="300"><small class="hint">Satu-dua kalimat. Tampil di kartu promo dan di banner beranda (maks. 300 huruf).</small></div>
        <div class="fld"><label for="body">Isi lengkap dan syarat</label><textarea id="body" name="body" rows="6">{{ old('body', $promo->body) }}</textarea><small class="hint">Tampil di halaman detail promo.</small></div>
    </section>

    <section class="adm-card form">
        <h2>2. Periode tayang</h2>
        <p class="hint">Kosongkan keduanya agar promo tampil terus. Setelah tanggal berakhir, promo otomatis disembunyikan dari situs.</p>
        <div class="form-cols">
            <div class="fld"><label for="starts_at">Mulai tanggal</label><input id="starts_at" type="date" name="starts_at" value="{{ old('starts_at', $promo->starts_at?->toDateString()) }}"></div>
            <div class="fld"><label for="ends_at">Berakhir tanggal</label><input id="ends_at" type="date" name="ends_at" value="{{ old('ends_at', $promo->ends_at?->toDateString()) }}"></div>
        </div>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo->is_active))><span><b>Aktif</b><small class="hint">Matikan untuk menyembunyikan promo sementara tanpa menghapusnya.</small></span></label>
    </section>

    <section class="adm-card form">
        <h2>3. Banner</h2>
        @if ($promo->banner)<img class="preview" src="{{ $promo->bannerUrl() }}" alt="Banner saat ini">@endif
        <div class="fld"><label for="photo">{{ $promo->banner ? 'Ganti banner' : 'Unggah banner' }}</label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small class="hint">Disarankan 1600 × 1000 px. JPG, PNG, atau WebP, maks. 8 MB.</small></div>
    </section>

    <div class="actionbar">
        <button class="btn">Simpan</button>
        <a class="btn btn-outline" href="{{ route('admin.promos.index') }}">Batal</a>
    </div>
</form>
@endsection
