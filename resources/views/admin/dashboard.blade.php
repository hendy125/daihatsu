@extends('layouts.admin')
@section('heading', 'Prospek Masuk')
@section('subtitle', 'Data pengunjung yang mengisi formulir Simulasi Kredit & Test Drive. Hubungi lewat WhatsApp, lalu ubah statusnya agar mudah dilacak.')
@section('content')
<div class="adm-card flush">
@if ($leads->isEmpty())
    <p class="empty">Belum ada prospek. Data akan muncul di sini setelah ada pengunjung yang mengisi formulir.</p>
@else
<table class="adm-table stack">
    <thead><tr><th>Waktu</th><th>Pelanggan</th><th>Minat</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach ($leads as $lead)
        <tr>
            <td data-label="Waktu">{{ $lead->created_at->translatedFormat('d M Y') }}<br><small>{{ $lead->created_at->format('H:i') }} WIB</small></td>
            <td data-label="Pelanggan">
                <strong>{{ $lead->name }}</strong><br>{{ $lead->phone }}<br>
                <a class="btn btn-wa btn-sm" href="https://wa.me/{{ wa_number($lead->phone) }}" target="_blank" rel="noopener">Balas via WhatsApp</a>
            </td>
            <td data-label="Minat">
                <ul class="lead-list">
                    @if ($lead->car_name)<li><b>Unit:</b> {{ $lead->car_name }}</li>@endif
                    @if ($lead->down_payment)<li><b>Rencana DP:</b> {{ $lead->down_payment }}</li>@endif
                    @if ($lead->tenor)<li><b>Tenor:</b> {{ $lead->tenor }} bulan</li>@endif
                    @if ($lead->test_drive_date)<li><b>Test drive:</b> {{ $lead->test_drive_date->translatedFormat('l, d F Y') }} {{ $lead->test_drive_time }}</li>@endif
                    @if ($lead->note)<li><b>Catatan:</b> {{ $lead->note }}</li>@endif
                </ul>
            </td>
            <td data-label="Status">
                <form method="post" action="{{ route('admin.leads.update', $lead) }}">
                    @csrf @method('patch')
                    <select name="status" data-autosubmit aria-label="Status {{ $lead->name }}">
                        @foreach (\App\Models\Lead::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($lead->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><button>Simpan</button></noscript>
                </form>
            </td>
            <td data-label="">
                <form method="post" action="{{ route('admin.leads.destroy', $lead) }}" data-confirm="Hapus prospek {{ $lead->name }}?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
{{ $leads->links('partials.pager') }}
@endsection
