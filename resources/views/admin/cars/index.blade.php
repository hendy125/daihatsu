@extends('layouts.admin')
@section('heading', 'Unit & Harga')
@section('subtitle', 'Kelola mobil, tipe, harga OTR, dan foto. Data di sini tampil di halaman Produk, Harga, dan detail tiap unit.')
@section('actions')<a class="btn" href="{{ route('admin.cars.create') }}">+ Tambah unit</a>@endsection
@section('content')
<div class="adm-card flush">
<table class="adm-table stack">
    <thead><tr><th>Foto</th><th>Unit</th><th>Kategori</th><th>Harga mulai</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($cars as $car)
        <tr>
            <td data-label=""><img class="thumb" src="{{ $car->photoUrl() }}" alt=""></td>
            <td data-label="Unit"><a class="title" href="{{ route('admin.cars.edit', $car) }}">{{ $car->name }}</a><br><small>{{ $car->variants->count() }} tipe · {{ $car->images->count() }} foto</small></td>
            <td data-label="Kategori">{{ $car->categoryLabel() }}</td>
            <td data-label="Harga mulai" class="num">{{ rupiah($car->startingPrice()) }}</td>
            <td data-label="Status">
                <span class="badge {{ $car->is_active ? 'ok' : 'off' }}">{{ $car->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
                @if ($car->is_featured)<span class="badge star">Unggulan</span>@endif
            </td>
            <td data-label="">
                <div class="row-actions">
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.cars.edit', $car) }}">Edit</a>
                    <form method="post" action="{{ route('admin.cars.destroy', $car) }}" data-confirm="Hapus {{ $car->name }} beserta semua tipe, harga, dan fotonya?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
