@extends('layouts.admin')
@section('heading', $user->exists ? 'Edit akun: '.$user->name : 'Tambah admin baru')
@section('subtitle', 'Akun admin bisa mengelola seluruh isi situs dan melihat data prospek.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('admin.users.index') }}">&larr; Kembali ke daftar</a>@endsection
@section('content')
<form method="post" class="form" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if ($user->exists) @method('put') @endif
    <section class="adm-card form">
        <h2>Data akun</h2>
        <div class="form-cols">
            <div class="fld"><label for="name">Nama <span class="req">*</span></label><input id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
            <div class="fld"><label for="email">Email <span class="req">*</span></label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required><small class="hint">Dipakai untuk masuk.</small></div>
        </div>
        <div class="form-cols">
            <div class="fld"><label for="password">Kata sandi @if (! $user->exists)<span class="req">*</span>@endif</label><input id="password" type="password" name="password" autocomplete="new-password" @required(! $user->exists)><small class="hint">{{ $user->exists ? 'Kosongkan jika tidak ingin mengganti.' : 'Minimal 10 karakter.' }}</small></div>
            <div class="fld"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" @required(! $user->exists)></div>
        </div>
    </section>
    <div class="actionbar"><button class="btn">Simpan</button><a class="btn btn-outline" href="{{ route('admin.users.index') }}">Batal</a></div>
</form>
@endsection
