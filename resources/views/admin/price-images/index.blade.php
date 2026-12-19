@extends('layouts.admin')
@section('heading', 'Foto Daftar Harga')
@section('subtitle', 'Foto price list resmi yang tampil di halaman Harga, di atas daftar harga teks. Pengunjung bisa mengetuk foto untuk memperbesar.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('prices') }}" target="_blank" rel="noopener">Lihat halaman Harga</a><a class="btn" href="{{ route('admin.price-images.create') }}">+ Tambah foto harga</a>@endsection
@section('content')
<form method="post" action="{{ route('admin.price-images.text') }}" class="form adm-card">
    @csrf @method('put')
    <h2>Daftar harga teks</h2>
    <p class="hint">Daftar harga per tipe (dari menu Unit & Harga) tidak dihapus. Di sini Anda hanya mengatur tampil atau tidaknya di halaman Harga.</p>
    <label class="check"><input type="checkbox" name="show_text" value="1" @checked($showText)><span><b>Tampilkan daftar harga teks</b><small class="hint">Matikan jika Anda hanya ingin menampilkan foto price list.</small></span></label>
    @if (! $showText && $images->where('is_active', true)->isEmpty())
        <p class="alert">Belum ada foto harga aktif, jadi daftar teks tetap tampil di situs.</p>
    @endif
    <button class="btn">Simpan pengaturan</button>
</form>

<div class="adm-card flush">
@if ($images->isEmpty())
    <p class="empty">Belum ada foto harga. Klik "Tambah foto harga" untuk mengunggah.</p>
@else
<table class="adm-table stack">
    <thead><tr><th>Foto</th><th>Judul</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($images as $image)
        <tr>
            <td data-label=""><img class="thumb" src="{{ $image->url() }}" alt=""></td>
            <td data-label="Judul"><a class="title" href="{{ route('admin.price-images.edit', $image) }}">{{ $image->title }}</a></td>
            <td data-label="Urutan">{{ $image->sort }}</td>
            <td data-label="Status"><span class="badge {{ $image->is_active ? 'ok' : 'off' }}">{{ $image->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
            <td data-label="">
                <div class="row-actions">
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.price-images.edit', $image) }}">Edit</a>
                    <form method="post" action="{{ route('admin.price-images.destroy', $image) }}" data-confirm="Hapus foto harga ini?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
