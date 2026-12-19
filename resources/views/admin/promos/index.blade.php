@extends('layouts.admin')
@section('heading', 'Promo')
@section('subtitle', 'Promo yang tampil di beranda dan halaman Promo. Promo aktif yang paling baru menjadi teks utama banner "Daihatsu Sahabatku". Promo otomatis berhenti tampil setelah tanggal berakhir.')
@section('actions')<a class="btn" href="{{ route('admin.promos.create') }}">+ Tambah promo</a>@endsection
@section('content')
<div class="adm-card flush">
@if ($promos->isEmpty())
    <p class="empty">Belum ada promo.</p>
@else
<table class="adm-table stack">
    <thead><tr><th>Banner</th><th>Promo</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($promos as $promo)
        @php
            $today = now()->startOfDay();
            [$label, $tone] = match (true) {
                ! $promo->is_active => ['Nonaktif', 'off'],
                $promo->starts_at && $promo->starts_at->gt($today) => ['Terjadwal', 'warn'],
                $promo->ends_at && $promo->ends_at->lt($today) => ['Sudah berakhir', 'off'],
                default => ['Sedang tampil', 'ok'],
            };
        @endphp
        <tr>
            <td data-label="">@if ($promo->banner)<img class="thumb" src="{{ $promo->bannerUrl() }}" alt="">@else<span class="thumb" style="display:grid;place-items:center;font-size:.7rem;color:var(--muted)">Tanpa banner</span>@endif</td>
            <td data-label="Promo"><a class="title" href="{{ route('admin.promos.edit', $promo) }}">{{ $promo->title }}</a><br><small>{{ $promo->summary }}</small></td>
            <td data-label="Periode">{{ $promo->starts_at?->format('d/m/Y') ?? 'Langsung' }} – {{ $promo->ends_at?->format('d/m/Y') ?? 'Tanpa batas' }}</td>
            <td data-label="Status"><span class="badge {{ $tone }}">{{ $label }}</span></td>
            <td data-label="">
                <div class="row-actions">
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.promos.edit', $promo) }}">Edit</a>
                    <form method="post" action="{{ route('admin.promos.destroy', $promo) }}" data-confirm="Hapus promo &quot;{{ $promo->title }}&quot;?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
