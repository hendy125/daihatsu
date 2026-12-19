@extends('layouts.admin')
@section('heading', 'Konten Situs')
@section('subtitle', 'Semua tulisan, gambar, dan kontak di situs bisa diubah di sini. Pilih bagian di bawah, ubah isinya, lalu tekan Simpan.')
@section('actions')<a class="btn btn-outline btn-sm" href="{{ route($section['url']) }}" target="_blank" rel="noopener">Lihat hasilnya di situs</a>@endsection
@section('content')
<nav class="tabs" aria-label="Bagian konten">
    @foreach (collect(config('content'))->reject(fn ($i) => $i['hidden'] ?? false) as $key => $item)
        <a href="{{ route('admin.content', $key) }}" @if ($key === $group) aria-current="page" @endif>{{ $item['label'] }}</a>
    @endforeach
</nav>
<form method="post" enctype="multipart/form-data" action="{{ route('admin.content.update', $group) }}" class="form">
    @csrf @method('put')
    <section class="adm-card form">
        <h2>{{ $section['label'] }}</h2>
        <p class="hint">{{ $section['desc'] }}</p>
        @foreach ($section['fields'] as $key => $field)
            @php [$label, $type] = $field; $hint = $field[3] ?? null; @endphp
            <div class="fld">
                <label for="f-{{ $key }}">{{ $label }}</label>
                @if ($type === 'image')
                    @if (content_image($key))
                        <img class="preview" src="{{ content_image($key) }}" alt="{{ $label }} saat ini">
                        <label class="check"><input type="checkbox" name="remove_{{ $key }}" value="1"> Hapus gambar ini</label>
                    @endif
                    <input id="f-{{ $key }}" type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp">
                @elseif ($type === 'text')
                    <input id="f-{{ $key }}" name="{{ $key }}" value="{{ old($key, content($key)) }}">
                @else
                    <textarea id="f-{{ $key }}" name="{{ $key }}" rows="{{ $type === 'lines' ? 7 : 3 }}">{{ old($key, content($key)) }}</textarea>
                @endif
                @if ($hint)<small class="hint">{{ $hint }}</small>@endif
            </div>
        @endforeach
    </section>
    <div class="actionbar">
        <button class="btn">Simpan bagian ini</button>
        <small class="hint">Hanya bagian "{{ $section['label'] }}" yang disimpan. Bagian lain tidak berubah.</small>
    </div>
</form>
@endsection
