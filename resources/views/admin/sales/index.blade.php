@extends('layouts.admin')
@section('heading', 'Profil Sales')
@section('subtitle', 'Semua profil sales ada di sini: profil utama dan sales tambahan. Klik Edit untuk mengubah, atau + Tambah sales untuk menambah profil baru.')
@section('actions')<a class="btn" href="{{ route('admin.sales.create') }}">+ Tambah sales</a>@endsection
@section('content')
<div class="adm-card flush">
<table class="adm-table stack">
    <thead><tr><th>Foto</th><th>Nama</th><th>WhatsApp</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
        <tr>
            <td data-label="">@if (content_image('sales_photo'))<img class="thumb" style="width:44px;height:44px;border-radius:50%" src="{{ content_image('sales_photo') }}" alt="">@else<span class="avatar" aria-hidden="true">{{ collect(explode(' ', content('sales_name')))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>@endif</td>
            <td data-label="Nama"><a class="title" href="{{ route('admin.sales.main') }}">{{ content('sales_name') }}</a> <span class="badge star">Utama</span><br><small>{{ content('sales_title') }}</small></td>
            <td data-label="WhatsApp">{{ content('phone') }}<br><small>diatur di Konten Situs → Kontak</small></td>
            <td data-label="Urutan">Pertama</td>
            <td data-label="Status"><span class="badge ok">Tampil</span></td>
            <td data-label=""><div class="row-actions"><a class="btn btn-outline btn-sm" href="{{ route('admin.sales.main') }}">Edit</a></div></td>
        </tr>
    @foreach ($people as $person)
        <tr>
            <td data-label="">@if ($person->photoUrl())<img class="thumb" style="width:44px;height:44px;border-radius:50%" src="{{ $person->photoUrl() }}" alt="">@else<span class="avatar" aria-hidden="true">{{ $person->initials() }}</span>@endif</td>
            <td data-label="Nama"><a class="title" href="{{ route('admin.sales.edit', $person) }}">{{ $person->name }}</a><br><small>{{ $person->title }}</small></td>
            <td data-label="WhatsApp">{{ $person->phone }}</td>
            <td data-label="Urutan">{{ $person->sort }}</td>
            <td data-label="Status"><span class="badge {{ $person->is_active ? 'ok' : 'off' }}">{{ $person->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
            <td data-label="">
                <div class="row-actions">
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.sales.edit', $person) }}">Edit</a>
                    <form method="post" action="{{ route('admin.sales.destroy', $person) }}" data-confirm="Hapus profil {{ $person->name }}?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@if ($people->isEmpty())<p class="empty">Belum ada sales tambahan. Klik "+ Tambah sales" untuk menambah.</p>@endif
</div>
@endsection
