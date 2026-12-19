<?php

namespace App\Support;

use App\Models\Setting;

/** Membaca konten situs sekali per request, dengan nilai awal dari config/content.php. */
class SiteContent
{
    private ?array $saved = null;

    /** @return array<string, array> semua definisi kolom, diindeks berdasarkan kunci */
    public static function fields(): array
    {
        return array_merge(...array_values(array_column(config('content'), 'fields')));
    }

    public function get(string $key): string
    {
        $this->saved ??= Setting::pluck('value', 'key')->all();

        // Baris yang tersimpan (walau kosong) mengalahkan nilai awal.
        return (string) (array_key_exists($key, $this->saved) ? $this->saved[$key] : (self::fields()[$key][2] ?? ''));
    }

    public function set(string $key, ?string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        $this->saved = null;
    }
}
