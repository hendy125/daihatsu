@extends('layouts.site')
@section('title', content('seo_simulation_title'))
@section('content')
<section class="wrap section narrow">
    <h1>{{ content('simulation_heading') }}</h1>
    <p class="preline">{{ content('simulation_intro') }}</p>
    @if ($errors->any())
        <div class="alert" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('simulation.store') }}" class="form card">
        @csrf
        <label>Nama lengkap <input name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"></label>
        <label>Nomor WhatsApp <input name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx" autocomplete="tel"></label>
        <label>Pilihan unit
            <select name="car" required>
                <option value="">Pilih unit</option>
                @foreach ($cars as $car)
                    <option value="{{ $car->slug }}" @selected(old('car', $selected) === $car->slug)>{{ $car->name }}</option>
                @endforeach
            </select>
        </label>
        <div class="row">
            <label>Rencana DP
                <select name="down_payment">
                    <option value="">Belum tahu</option>
                    @foreach (content_lines('dp_options') as $dp)
                        <option @selected(old('down_payment') === $dp)>{{ $dp }}</option>
                    @endforeach
                </select>
            </label>
            <label>Tenor
                <select name="tenor">
                    <option value="">Belum tahu</option>
                    @foreach ([12, 24, 36, 48, 60] as $tenor)
                        <option value="{{ $tenor }}" @selected(old('tenor') == $tenor)>{{ $tenor }} bulan</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="row">
            <label>Tanggal test drive (opsional) <input type="date" name="test_drive_date" min="{{ now()->toDateString() }}" value="{{ old('test_drive_date') }}"></label>
            <label>Jam <input type="time" name="test_drive_time" value="{{ old('test_drive_time') }}"></label>
        </div>
        <label>Catatan <textarea name="note" rows="3" maxlength="500">{{ old('note') }}</textarea></label>
        <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
        <button class="btn" type="submit">{{ content('simulation_button') }}</button>
        <p class="small muted">{{ content('simulation_privacy') }}</p>
    </form>
</section>
@endsection
