@extends('layouts.admin')
@section('heading', 'Akun Admin')
@section('subtitle', 'Orang yang bisa masuk ke panel admin ini. Semua akun memiliki akses penuh.')
@section('actions')<a class="btn" href="{{ route('admin.users.create') }}">+ Tambah admin</a>@endsection
@section('content')
<div class="adm-card flush">
<table class="adm-table stack">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($users as $user)
        <tr>
            <td data-label="Nama"><a class="title" href="{{ route('admin.users.edit', $user) }}">{{ $user->name }}</a> @if ($user->is(auth()->user()))<span class="badge star">Anda</span>@endif</td>
            <td data-label="Email">{{ $user->email }}</td>
            <td data-label="Role"><span class="badge ok">{{ ucfirst($user->role) }}</span></td>
            <td data-label="">
                <div class="row-actions">
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                    @unless ($user->is(auth()->user()))
                        <form method="post" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Hapus akun {{ $user->name }}?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    @endunless
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>

<form method="post" action="{{ route('admin.password') }}" class="form adm-card">
    @csrf @method('put')
    <h2>Ganti kata sandi saya</h2>
    <p class="hint">Gunakan minimal 10 karakter.</p>
    <div class="form-cols">
        <div class="fld"><label for="current_password">Kata sandi sekarang</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password"></div>
        <div class="fld"><label for="new_password">Kata sandi baru</label><input id="new_password" type="password" name="password" required autocomplete="new-password"></div>
        <div class="fld"><label for="password_confirmation">Ulangi kata sandi baru</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    </div>
    <button class="btn">Ganti kata sandi</button>
</form>
@endsection
