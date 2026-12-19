@extends('layouts.admin')
@section('heading', 'Edit profil sales utama')
@section('subtitle', 'Profil ini tampil pertama di beranda dan di footer. Nomor WhatsApp diatur di Konten Situs → Kontak.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route('admin.sales.index') }}">&larr; Kembali ke daftar</a>@endsection
@section('content')
<form method="post" enctype="multipart/form-data" class="form" action="{{ route('admin.content.update', 'sales') }}">
    @csrf @method('put')
    <section class="adm-card form">
        <h2>1. Data sales</h2>
        @foreach (['sales_name', 'sales_title', 'sales_badge', 'sales_bio'] as $key)
            @php $field = $section['fields'][$key]; [$label, $type] = $field; @endphp
            <div class="fld">
                <label for="f-{{ $key }}">{{ $label }}</label>
                @if ($type === 'text')<input id="f-{{ $key }}" name="{{ $key }}" value="{{ old($key, content($key)) }}">
                @else<textarea id="f-{{ $key }}" name="{{ $key }}" rows="3">{{ old($key, content($key)) }}</textarea>@endif
            </div>
        @endforeach
    </section>
    <section class="adm-card form">
        <h2>2. Foto</h2>
        <div class="fld">
            <label for="f-sales_photo">Foto profil</label>
            @if (content_image('sales_photo'))
                <img class="preview" src="{{ content_image('sales_photo') }}" alt="Foto saat ini">
                <label class="check"><input type="checkbox" name="remove_sales_photo" value="1"> Hapus foto</label>
            @endif
            <input id="f-sales_photo" type="file" name="sales_photo" accept="image/jpeg,image/png,image/webp">
            <small class="hint">Disarankan foto persegi dengan wajah di tengah. Jika kosong, tampil inisial nama.</small>
        </div>
    </section>
    <section class="adm-card form">
        <h2>3. Judul bagian sales tambahan</h2>
        <div class="fld">
            <label for="f-team_title">{{ $section['fields']['team_title'][0] }}</label>
            <input id="f-team_title" name="team_title" value="{{ old('team_title', content('team_title')) }}">
            <small class="hint">{{ $section['fields']['team_title'][3] }}</small>
        </div>
    </section>
    <div class="actionbar"><button class="btn">Simpan</button><a class="btn btn-outline" href="{{ route('admin.sales.index') }}">Batal</a></div>
</form>
@endsection
