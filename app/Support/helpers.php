<?php

use App\Support\SiteContent;

if (! function_exists('content')) {
    /** Teks/gambar situs yang diatur admin. Mengembalikan '' bila dikosongkan. */
    function content(string $key): string
    {
        return app(SiteContent::class)->get($key);
    }
}

if (! function_exists('content_image')) {
    function content_image(string $key): ?string
    {
        return content($key) !== '' ? asset('uploads/'.content($key)) : null;
    }
}

if (! function_exists('content_lines')) {
    /** @return list<string> */
    function content_lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', content($key)))));
    }
}

if (! function_exists('categories')) {
    /** @return array<string, string> */
    function categories(): array
    {
        return [
            'mpv' => content('category_mpv'),
            'suv' => content('category_suv'),
            'city-car' => content('category_city'),
            'niaga' => content('category_niaga'),
        ];
    }
}

if (! function_exists('rupiah')) {
    function rupiah(int|float|null $value): string
    {
        return $value === null ? 'Hubungi sales' : 'Rp '.number_format($value, 0, ',', '.');
    }
}

if (! function_exists('wa_number')) {
    /** Ubah "0821-1623-4434" menjadi format internasional "6282116234434". */
    function wa_number(?string $phone = null): string
    {
        return preg_replace(['/\D/', '/^0/'], ['', '62'], $phone ?? content('phone'));
    }
}

if (! function_exists('wa_text')) {
    /** @param array<string, string> $replace */
    function wa_text(string $key, array $replace = []): string
    {
        return strtr(content($key), ['{sales}' => content('sales_name'), ...$replace]);
    }
}

if (! function_exists('wa_url')) {
    function wa_url(?string $message = null, ?string $phone = null): string
    {
        return 'https://wa.me/'.wa_number($phone).'?text='.rawurlencode($message ?? wa_text('wa_general'));
    }
}

if (! function_exists('wa_car_message')) {
    function wa_car_message(string $car, ?string $variant = null): string
    {
        return wa_text('wa_car', ['{unit}' => 'Daihatsu '.$car.($variant ? ' tipe '.$variant : '')]);
    }
}
