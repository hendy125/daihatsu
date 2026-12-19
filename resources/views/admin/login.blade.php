@extends('layouts.admin')
@section('heading', 'Masuk')
@section('content')
<form method="post" action="{{ route('login') }}" class="form adm-card">
    @csrf
    <h1>Masuk Admin</h1>
    <p class="hint">Gunakan email dan kata sandi akun admin.</p>
    <div class="fld"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div class="fld"><label for="password">Kata sandi</label><input id="password" type="password" name="password" required></div>
    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
    <button class="btn">Masuk</button>
</form>
@endsection
