<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /** Aman dijalankan ulang: data yang sudah diubah lewat admin tidak ditimpa. */
    public function run(): void
    {
        $this->seedAdmin();

        foreach (require database_path('data/cars.php') as $i => [$name, $category, $featured, $tagline, $specs, $variants]) {
            $car = Car::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'category' => $category,
                'is_featured' => $featured,
                'tagline' => $tagline,
                'specs' => $specs,
                'description' => "Daihatsu $name: $tagline.".' Konsultasikan pilihan tipe, warna, dan paket kredit untuk wilayah Bandung dan Jawa Barat.',
                'sort' => $i,
            ]);
            if ($car->wasRecentlyCreated) {
                $position = 0;
                foreach ($variants as $variant => $price) {
                    $car->variants()->create(['name' => (string) $variant, 'price' => $price, 'sort' => $position++]);
                }
            }
        }

        $promos = [
            ['paket-dp-ringan', 'Paket Kredit DP Ringan', 'Pilihan uang muka ringan untuk unit Daihatsu. Hubungi sales untuk simulasi sesuai tipe dan profil Anda.'],
            ['angsuran-terjangkau', 'Angsuran Terjangkau, Tenor Fleksibel', 'Sesuaikan tenor dengan kemampuan bulanan Anda. Minta perhitungan lengkapnya lewat WhatsApp.'],
            ['kendaraan-usaha', 'Konsultasi Kendaraan Usaha Gran Max', 'Pick up, box, blind van, atau minibus: kami bantu pilih tipe yang pas untuk usaha Anda.'],
        ];
        // Dibalik agar entri pertama menjadi promo terbaru (banner utama).
        foreach (array_reverse($promos) as [$slug, $title, $summary]) {
            Promo::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'summary' => $summary,
                'body' => "$summary\n\nSyarat dan ketentuan mengikuti persetujuan lembaga pembiayaan. Nilai DP dan angsuran dikonfirmasi oleh sales resmi.",
            ]);
        }

    }

    private function seedAdmin(): void
    {
        if (User::exists()) {
            return;
        }
        $email = config('dealer.admin_email');
        $password = config('dealer.admin_password') ?: Str::password(14, symbols: false);
        User::create(['name' => content('sales_name'), 'email' => $email, 'password' => Hash::make($password)]);

        $this->command?->warn("Akun admin dibuat — email: $email  kata sandi: $password");
        $this->command?->warn('Catat sekarang dan ganti setelah login pertama.');
    }
}
