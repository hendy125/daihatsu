@extends('layouts.admin')
@section('heading', 'Banner Slider')
@section('subtitle', 'Foto banner penuh di paling atas beranda yang bergeser otomatis sesuai urutan. Jika tidak ada banner aktif, slider disembunyikan.')
@section('actions')<a class="btn" href="{{ route('admin.banners.create') }}">+ Tambah banner</a>@endsection
@section('content')
<p class="hint" style="margin-bottom:12px">Kecepatan geser diatur di <a href="{{ route('admin.content', 'beranda') }}">Konten Situs → Beranda</a>.</p>
<div class="adm-card flush">
@if ($banners->isEmpty())
    <p class="empty">Belum ada banner. Klik "Tambah banner" untuk memulai.</p>
@else
<table class="adm-table stack">
    <thead><tr><th>Gambar</th><th>Judul</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($banners as $banner)
        <tr>
            <td data-label=""><img class="thumb" src="{{ $banner->imageUrl() }}" alt=""></td>
            <td data-label="Judul"><a class="title" href="{{ route('admin.banners.edit', $banner) }}">{{ $banner->title }}</a>@if ($banner->link)<br><small>Tautan: {{ $banner->link }}</small>@endif</td>
            <td data-label="Urutan">{{ $banner->sort }}</td>
            <td data-label="Status"><span class="badge {{ $banner->is_active ? 'ok' : 'off' }}">{{ $banner->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
            <td data-label="">
                <div class="row-actions">
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.banners.edit', $banner) }}">Edit</a>
                    <form method="post" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="Hapus banner ini?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
