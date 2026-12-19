<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = ['baru' => 'Baru', 'dihubungi' => 'Sudah dihubungi', 'spk' => 'SPK', 'batal' => 'Batal'];

    protected $fillable = ['name', 'phone', 'car_name', 'down_payment', 'tenor', 'test_drive_date', 'test_drive_time', 'note', 'status'];

    protected $casts = ['test_drive_date' => 'date'];

    /** Ringkasan untuk pesan WhatsApp dan email. */
    public function summary(): string
    {
        $lines = [
            'Nama' => $this->name,
            'No. WhatsApp' => $this->phone,
            'Unit' => $this->car_name,
            'Rencana DP' => $this->down_payment,
            'Tenor' => $this->tenor ? $this->tenor.' bulan' : null,
            'Jadwal test drive' => $this->test_drive_date
                ? trim($this->test_drive_date->translatedFormat('l, d F Y').' '.$this->test_drive_time)
                : null,
            'Catatan' => $this->note,
        ];

        return collect($lines)->filter()->map(fn ($v, $k) => "$k: $v")->implode("\n");
    }
}
