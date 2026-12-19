@extends('layouts.admin')
@section('heading', 'Galeri Serah Terima')
@section('subtitle', 'Foto pelanggan saat serah terima unit. Tampil di beranda dan halaman Galeri. Unggah hanya foto yang sudah mendapat izin pelanggan.')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ route('admin.deliveries.store') }}" class="form adm-card">
    @csrf
    <h2>Tambah foto baru</h2>
    <div class="fld"><label for="photo">Foto <span class="req">*</span></label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required><small class="hint">JPG, PNG, atau WebP, maks. 8 MB.</small></div>
    <div class="form-cols">
        <div class="fld"><label for="caption">Keterangan <span class="req">*</span></label><input id="caption" name="caption" required maxlength="150" placeholder="Serah terima Xenia — Bapak A, Cimahi"></div>
        <div class="fld"><label for="delivered_at">Tanggal serah terima</label><input id="delivered_at" type="date" name="delivered_at"></div>
    </div>
    <button class="btn">Unggah foto</button>
</form>

<section class="adm-card">
    <h2>Foto yang sudah diunggah ({{ $deliveries->count() }})</h2>
    @if ($deliveries->isEmpty())
        <p class="empty">Belum ada foto.</p>
    @else
        <div class="photo-grid">
            @foreach ($deliveries as $d)
                <figure><img src="{{ $d->url() }}" alt="{{ $d->caption }}">
                    <figcaption>{{ $d->caption }}
                        <form method="post" action="{{ route('admin.deliveries.destroy', $d) }}" data-confirm="Hapus foto ini?">@csrf @method('delete')<button class="link-danger">Hapus</button></form>
                    </figcaption></figure>
            @endforeach
        </div>
    @endif
</section>
@endsection
