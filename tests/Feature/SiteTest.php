<?php

namespace Tests\Feature;

use App\Mail\LeadReceived;
use App\Models\Car;
use App\Models\Lead;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_semua_halaman_publik_terbuka(): void
    {
        foreach (['/', '/mobil', '/mobil?kategori=suv', '/harga', '/promo', '/promo/paket-dp-ringan', '/galeri', '/kontak', '/simulasi-kredit', '/sitemap.xml', '/robots.txt', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (Car::all() as $car) {
            $this->get("/mobil/{$car->slug}")->assertOk()->assertSee($car->name);
        }
        $this->get('/mobil?kategori=xyz')->assertNotFound();
        $this->get('/tidak-ada')->assertNotFound();
    }

    public function test_beranda_memuat_identitas_sesuai_brd(): void
    {
        $this->get('/')
            ->assertSee('Daihatsu Sahabatku')
            ->assertSee('Sendi Septiriandi')
            ->assertSee('7750338181')
            ->assertSee('PT Tunas Mobilindo Perkasa')
            ->assertSee('https://wa.me/6282116234434', false)
            ->assertSee('sendy999')
            ->assertSee('sendi999');
    }

    public function test_tombol_whatsapp_menyebut_unit_yang_dilihat(): void
    {
        $this->get('/mobil/xenia')
            ->assertSee(rawurlencode('Daihatsu Xenia'), false)
            ->assertSee(rawurlencode('Daihatsu Xenia tipe 1.3 M MT'), false);
    }

    public function test_formulir_menyimpan_prospek_kirim_email_dan_lanjut_ke_whatsapp(): void
    {
        Mail::fake();

        $response = $this->post('/simulasi-kredit', [
            'name' => 'Budi', 'phone' => '081234567890', 'car' => 'ayla', 'down_payment' => 'Rp 25–50 juta',
            'tenor' => 36, 'test_drive_date' => now()->addDay()->toDateString(), 'test_drive_time' => '10:00',
        ]);

        $response->assertRedirect();
        $target = $response->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/6282116234434?text=', $target);
        $this->assertStringContainsString('Unit: Ayla', rawurldecode($target));
        $this->assertStringContainsString('Tenor: 36 bulan', rawurldecode($target));
        $this->assertDatabaseHas('leads', ['name' => 'Budi', 'car_name' => 'Ayla']);
        Mail::assertSent(LeadReceived::class);
    }

    public function test_formulir_menolak_data_salah_dan_bot(): void
    {
        $this->post('/simulasi-kredit', ['name' => '', 'phone' => 'abc', 'car' => 'bmw'])
            ->assertSessionHasErrors(['name', 'phone', 'car']);
        $this->post('/simulasi-kredit', ['website' => 'spam', 'name' => 'x'])->assertRedirect('/');
        $this->assertSame(0, Lead::count());
    }

    public function test_promo_kedaluwarsa_tidak_tampil(): void
    {
        Promo::where('slug', 'paket-dp-ringan')->update(['ends_at' => now()->subDay()]);

        $this->get('/promo')->assertDontSee('Paket Kredit DP Ringan');
        $this->get('/promo/paket-dp-ringan')->assertNotFound();
    }

    public function test_admin_wajib_login(): void
    {
        foreach (['/admin', '/admin/unit', '/admin/promo', '/admin/galeri', '/admin/konten', '/admin/pengguna'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
    }

    public function test_semua_halaman_admin_terbuka(): void
    {
        $this->actingAs(User::first());
        Lead::create(['name' => 'Ani', 'phone' => '081200000000']);
        foreach (['/admin', '/admin/unit', '/admin/unit/create', '/admin/unit/'.Car::first()->id.'/edit', '/admin/promo', '/admin/promo/create', '/admin/promo/'.Promo::first()->id.'/edit', '/admin/galeri', '/admin/konten', '/admin/pengguna', '/admin/pengguna/create', '/admin/pengguna/'.User::first()->id.'/edit'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_mengubah_harga_menambah_tipe_dan_foto_webp(): void
    {
        $this->actingAs(User::first());
        $car = Car::where('slug', 'ayla')->first();
        [$first, $second] = $car->variants->take(2)->values()->all();

        $this->put("/admin/unit/{$car->id}", [
            'name' => 'Ayla', 'category' => 'city-car', 'is_active' => '1',
            'variants' => [
                "v{$first->id}" => ['name' => $first->name, 'price' => 'Rp 160.000.000'],
                "v{$second->id}" => ['name' => $second->name, 'price' => '1', 'delete' => '1'],
                'n0' => ['name' => 'Tipe Baru', 'price' => '170.000.000'],
            ],
            'photos' => [UploadedFile::fake()->image('ayla.jpg', 2400, 1500)],
        ])->assertSessionHasErrors("variants.v{$second->id}.price");

        $this->put("/admin/unit/{$car->id}", [
            'name' => 'Ayla', 'category' => 'city-car', 'is_active' => '1',
            'variants' => [
                "v{$first->id}" => ['name' => $first->name, 'price' => 'Rp 160.000.000'],
                "v{$second->id}" => ['name' => $second->name, 'price' => '200000000', 'delete' => '1'],
                'n0' => ['name' => 'Tipe Baru', 'price' => '170.000.000'],
            ],
            'photos' => [UploadedFile::fake()->image('ayla.jpg', 2400, 1500)],
        ])->assertSessionHasNoErrors();

        $this->assertSame(160000000, $first->fresh()->price);
        $this->assertNull($second->fresh());
        $this->assertDatabaseHas('car_variants', ['car_id' => $car->id, 'name' => 'Tipe Baru', 'price' => 170000000]);

        $path = public_path('uploads/'.$car->images()->first()->path);
        $this->assertSame('image/webp', File::mimeType($path));
        $this->assertSame(1600, getimagesize($path)[0]);
        $this->delete('/admin/foto/'.$car->images()->first()->id);
        $this->assertFileDoesNotExist($path);
    }

    public function test_admin_membuat_banner_promo_dan_galeri(): void
    {
        $this->actingAs(User::first());

        $this->post('/admin/promo', [
            'title' => 'Promo Akhir Tahun', 'summary' => 'Ringkasan', 'is_active' => '1',
            'photo' => UploadedFile::fake()->image('b.png', 1600, 1000),
        ])->assertSessionHasNoErrors();
        $this->post('/admin/galeri', ['caption' => 'Serah terima', 'photo' => UploadedFile::fake()->image('d.jpg')])
            ->assertSessionHasNoErrors();

        $this->get('/')->assertSee('Promo Akhir Tahun')->assertSee('Serah terima');

        foreach (['promos', 'deliveries'] as $folder) {
            File::cleanDirectory(public_path("uploads/$folder"));
        }
    }

    public function test_seeder_aman_dijalankan_ulang(): void
    {
        $car = Car::where('slug', 'ayla')->first();
        $car->variants()->first()->update(['price' => 1234567]);

        $this->seed();

        $this->assertSame(9, Car::count());
        $this->assertSame(1, User::count());
        $this->assertDatabaseHas('car_variants', ['price' => 1234567]);
    }

    public function test_akun_tanpa_role_admin_ditolak(): void
    {
        $user = User::first();
        $user->forceFill(['role' => 'lain'])->save();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->put('/admin/konten/identitas', ['dealer_name' => 'X'])->assertForbidden();
    }

    public function test_admin_mengelola_akun_admin(): void
    {
        $this->actingAs($me = User::first());

        $this->post('/admin/pengguna', ['name' => 'Admin Dua', 'email' => 'dua@example.com', 'password' => 'rahasia-sekali-1', 'password_confirmation' => 'rahasia-sekali-1'])
            ->assertSessionHasNoErrors();
        $second = User::where('email', 'dua@example.com')->first();
        $this->assertTrue($second->isAdmin());

        $old = $second->password;
        $this->put("/admin/pengguna/{$second->id}", ['name' => 'Ganti', 'email' => 'dua@example.com'])->assertSessionHasNoErrors();
        $this->assertSame($old, $second->fresh()->password);

        $this->delete("/admin/pengguna/{$me->id}")->assertSessionHasErrors('user');
        $this->delete("/admin/pengguna/{$second->id}")->assertSessionHasNoErrors();
        $this->assertSame(1, User::count());
    }

    /** Setiap kolom teks di admin harus benar-benar muncul di situs. */
    public function test_semua_konten_teks_dapat_diubah_dan_tampil_di_situs(): void
    {
        $this->actingAs(User::first());
        \App\Models\Delivery::query()->delete();

        $expected = [];
        foreach (config('content') as $group => $section) {
            $input = [];
            foreach ($section['fields'] as $key => [, $type]) {
                if ($type === 'image' || $key === 'slider_interval') {
                    continue;
                }
                $token = 'uji'.str_replace('_', '', $key).'x';
                $input[$key] = match ($key) {
                    'phone' => '081299998888',
                    'email' => "$token@example.com",
                    default => $token.(str_starts_with($key, 'wa_') ? ' {sales} {unit} {promo}' : '').($key === 'price_note' ? ' {periode}' : ''),
                };
                $expected[$key] = $key === 'phone' ? '081299998888' : $token;
            }
            $this->put("/admin/konten/$group", $input)->assertSessionHasNoErrors();
        }

        \App\Models\SalesPerson::create(['name' => 'Sales Dua', 'phone' => '081377776666']);
        $pages = ['/', '/mobil', '/mobil/ayla', '/harga', '/promo', '/promo/paket-dp-ringan', '/simulasi-kredit', '/galeri', '/kontak'];
        $html = fn (array $urls) => collect($urls)->map(fn ($u) => rawurldecode($this->get($u)->assertOk()->getContent()))->implode("\n");
        $all = $html($pages);

        // Judul galeri di beranda hanya muncul bila sudah ada foto.
        \App\Models\Delivery::create(['photo' => 'x.webp', 'caption' => 'Contoh']);
        $all .= $html(['/']);

        // Teks cadangan hanya muncul saat tidak ada promo / teks banner kosong.
        Promo::query()->delete();
        app(\App\Support\SiteContent::class)->set('hero_text', null);
        $all .= $html(['/', '/promo']);

        $all .= rawurldecode($this->post('/simulasi-kredit', ['name' => 'B', 'phone' => '081234567890', 'car' => 'ayla'])->headers->get('Location'));

        $missing = array_keys(array_filter($expected, fn ($token) => ! str_contains($all, $token)));
        $this->assertSame([], $missing);
        $this->assertStringContainsString('https://wa.me/6281299998888', $all);
        $this->assertStringNotContainsString('6282116234434', $all);
    }

    public function test_konten_wajib_dan_media_sosial(): void
    {
        $this->actingAs(User::first());

        $this->put('/admin/konten/kontak', ['phone' => '', 'email' => 'bukan-email'])->assertSessionHasErrors(['phone', 'email']);
        $this->put('/admin/konten/kontak', [
            'phone' => '0821-1623-4434', 'email' => 'a@b.com', 'bank_name' => 'BCA', 'bank_number' => '1', 'bank_holder' => 'PT',
            'instagram' => 'https://www.instagram.com/akunbaru/?hl=id', 'tiktok' => '',
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertSee('instagram.com/akunbaru"', false)->assertDontSee('tiktok.com');
    }

    public function test_gambar_konten_bisa_diunggah_dan_dihapus(): void
    {
        $this->actingAs(User::first());

        $this->put('/admin/konten/identitas', [
            'dealer_name' => 'Dealer', 'company' => 'PT', 'logo' => UploadedFile::fake()->image('logo.png', 400, 100),
        ])->assertSessionHasNoErrors();
        $path = public_path('uploads/'.content('logo'));
        $this->assertFileExists($path);
        $this->get('/')->assertSee(content_image('logo'), false);

        $this->put('/admin/konten/identitas', ['dealer_name' => 'Dealer', 'company' => 'PT', 'remove_logo' => '1']);
        $this->assertFileDoesNotExist($path);
        $this->assertSame('', content('logo'));
    }

    public function test_logo_tampil_di_samping_teks_dan_favicon_bisa_diganti(): void
    {
        $this->get('/')->assertSee('class="brand-logo"', false)->assertSee('img/logo.svg', false)->assertSee('img/favicon.svg', false)->assertSee('TUNAS');

        $this->actingAs(User::first());
        $this->put('/admin/konten/identitas', [
            'dealer_name' => 'Dealer', 'company' => 'PT',
            'logo' => UploadedFile::fake()->image('logo.png', 300, 100),
            'favicon' => UploadedFile::fake()->image('icon.png', 400, 200),
        ])->assertSessionHasNoErrors();

        $favicon = public_path('uploads/'.content('favicon'));
        $this->assertStringEndsWith('.png', $favicon);
        $this->assertSame([256, 256], array_slice(getimagesize($favicon), 0, 2));
        $this->get('/')->assertSee(content_image('logo'), false)->assertSee(content_image('favicon'), false)->assertSee('TUNAS')->assertDontSee('img/favicon.svg', false);
        $this->get('/admin/konten')->assertOk()->assertSee(content_image('favicon'), false);

        $this->put('/admin/konten/identitas', ['dealer_name' => 'Dealer', 'company' => 'PT', 'remove_logo' => '1', 'remove_favicon' => '1']);
        $this->assertFileDoesNotExist($favicon);
        $this->get('/')->assertSee('img/favicon.svg', false);
    }

    public function test_slider_banner_beranda(): void
    {
        $this->get('/')->assertDontSee('class="slider"', false);

        $this->actingAs(User::first());
        $this->get('/admin/banner')->assertOk();
        $this->get('/admin/banner/create')->assertOk();
        $this->post('/admin/banner', ['title' => 'Banner Satu', 'sort' => 2, 'is_active' => '1', 'photo' => UploadedFile::fake()->image('a.jpg', 2400, 900), 'mobile_photo' => UploadedFile::fake()->image('m.jpg', 900, 675), 'link' => '/promo'])->assertSessionHasNoErrors();
        $this->post('/admin/banner', ['title' => 'Banner Dua', 'sort' => 1, 'is_active' => '1', 'photo' => UploadedFile::fake()->image('b.png', 1920, 720)])->assertSessionHasNoErrors();
        $this->post('/admin/banner', ['title' => 'Tersembunyi', 'photo' => UploadedFile::fake()->image('c.jpg', 1920, 720)]);
        $this->post('/admin/banner', ['title' => 'Salah', 'link' => 'javascript:alert(1)', 'photo' => UploadedFile::fake()->image('d.jpg')])->assertSessionHasErrors('link');
        $this->post('/admin/banner', ['title' => 'Tanpa foto'])->assertSessionHasErrors('photo');

        $this->put('/admin/konten/beranda', ['slider_interval' => '1'])->assertSessionHasErrors('slider_interval');
        $this->put('/admin/konten/beranda', ['slider_interval' => '7'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('data-interval="7000"', false);
        $this->put('/admin/konten/beranda', ['slider_interval' => '5']);

        $html = $this->get('/')->assertOk()->assertSee('class="slider"', false)->assertSee('data-interval="5000"', false)->getContent();
        $this->assertTrue(strpos($html, 'Banner Dua') < strpos($html, 'Banner Satu'));
        $this->assertStringNotContainsString('Tersembunyi', $html);
        $this->assertStringContainsString('max-width: 700px', $html);
        $this->assertTrue(strpos($html, 'class="slider"') < strpos($html, 'class="hero"'));

        $banner = \App\Models\Banner::where('title', 'Banner Satu')->first();
        $paths = [public_path('uploads/'.$banner->image), public_path('uploads/'.$banner->mobile_image)];
        $this->assertSame(2000, getimagesize($paths[0])[0]);
        $this->delete("/admin/banner/{$banner->id}");
        foreach ($paths as $path) {
            $this->assertFileDoesNotExist($path);
        }
        \Illuminate\Support\Facades\File::cleanDirectory(public_path('uploads/banners'));
    }

    public function test_foto_harga_dan_sakelar_daftar_teks(): void
    {
        $this->get('/harga')->assertSee('1.3 M MT')->assertDontSee('price-photo', false);

        $this->actingAs(User::first());
        $this->get('/admin/foto-harga')->assertOk();
        $this->get('/admin/foto-harga/create')->assertOk();
        $this->post('/admin/foto-harga', ['title' => 'Harga Kedua', 'sort' => 2, 'is_active' => '1', 'photo' => UploadedFile::fake()->image('b.png', 1500, 2000)])->assertSessionHasNoErrors();
        $this->post('/admin/foto-harga', ['title' => 'Harga Pertama', 'sort' => 1, 'is_active' => '1', 'photo' => UploadedFile::fake()->image('a.jpg', 3000, 2000)])->assertSessionHasNoErrors();
        $this->post('/admin/foto-harga', ['title' => 'Harga Tersembunyi', 'photo' => UploadedFile::fake()->image('c.jpg')]);
        $this->post('/admin/foto-harga', ['title' => 'Tanpa foto'])->assertSessionHasErrors('photo');

        $html = $this->get('/harga')->assertOk()->assertSee('1.3 M MT')->getContent();
        $this->assertTrue(strpos($html, 'Harga Pertama') < strpos($html, 'Harga Kedua'));
        $this->assertTrue(strpos($html, 'Harga Kedua') < strpos($html, 'price-group'));
        $this->assertStringNotContainsString('Harga Tersembunyi', $html);
        $first = \App\Models\PriceImage::where('title', 'Harga Pertama')->first();
        $this->assertSame(2400, getimagesize(public_path('uploads/'.$first->image))[0]);

        // Sembunyikan teks: foto tetap, teks hilang dari halaman, data tidak terhapus.
        $this->put('/admin/foto-harga/teks', [])->assertSessionHas('ok');
        $this->get('/harga')->assertSee('Harga Pertama')->assertDontSee('price-group', false)->assertDontSee('1.3 M MT');
        $this->assertGreaterThan(0, Car::where('slug', 'xenia')->first()->variants()->count());
        $this->get('/mobil/xenia')->assertSee('1.3 M MT');

        // Tampilkan lagi.
        $this->put('/admin/foto-harga/teks', ['show_text' => '1']);
        $this->get('/harga')->assertSee('price-group', false);

        // Tanpa foto aktif, teks tidak boleh hilang walau sakelar mati.
        $this->put('/admin/foto-harga/teks', []);
        \App\Models\PriceImage::query()->update(['is_active' => false]);
        $this->get('/harga')->assertSee('price-group', false)->assertDontSee('price-photo', false);

        $this->delete("/admin/foto-harga/{$first->id}");
        $this->assertFileDoesNotExist(public_path('uploads/'.$first->image));
        \Illuminate\Support\Facades\File::cleanDirectory(public_path('uploads/prices'));
    }

    public function test_profil_sales_utama_digabung_di_halaman_profil_sales(): void
    {
        $this->actingAs(User::first());
        $this->get('/admin/profil-sales')->assertOk()->assertSee('Profil Sales')->assertSee('Utama')->assertSee('Sendi Septiriandi')->assertDontSee('Tim Sales');
        $this->get('/admin/profil-sales/utama')->assertOk()->assertSee('name="sales_name"', false)->assertSee('name="team_title"', false);
        $this->get('/admin/konten/sales')->assertRedirect('/admin/profil-sales/utama');
        $this->get('/admin/konten/identitas')->assertOk()->assertDontSee('/admin/konten/sales', false);
        $this->put('/admin/konten/sales', ['sales_name' => '', 'sales_title' => 'X'])->assertSessionHasErrors('sales_name');
        $this->put('/admin/konten/sales', ['sales_name' => 'Sales Utama Baru', 'sales_title' => 'Senior Sales'])->assertRedirect('/admin/profil-sales');
        $this->get('/')->assertSee('Sales Utama Baru');
        $this->get('/admin/profil-sales')->assertSee('Sales Utama Baru');
    }

    public function test_foto_galeri_dan_harga_bisa_diperbesar(): void
    {
        \App\Models\Delivery::create(['photo' => 'x.webp', 'caption' => 'Serah Terima Satu']);
        \App\Models\PriceImage::create(['title' => 'Price List Satu', 'image' => 'x.webp', 'is_active' => true, 'sort' => 1]);
        $this->get('/galeri')->assertOk()->assertSee('data-lightbox="galeri"', false)->assertSee('data-caption="Serah Terima Satu"', false);
        $this->get('/harga')->assertOk()->assertSee('data-lightbox="harga"', false)->assertSee('data-caption="Price List Satu"', false);
        $this->assertStringContainsString('a[data-lightbox]', file_get_contents(public_path('js/app.js')));
    }

    public function test_footer_logo_peta_dan_tanpa_rekening(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $footer = substr($html, strpos($html, '<footer'));
        $this->assertStringContainsString('footer-logo', $footer);
        $this->assertStringContainsString('footer-map', $footer);
        $this->assertStringContainsString('Lokasi Kami', $footer);
        $this->assertStringNotContainsString('Rekening Resmi', $footer);
        $this->assertStringNotContainsString('7750338181', $footer);
        $this->assertTrue(strpos($footer, 'footer-map') < strpos($footer, 'Kontak Sales Resmi'));

        $this->actingAs(User::first());
        $this->put('/admin/konten/identitas', ['dealer_name' => 'Dealer', 'company' => 'PT', 'logo' => UploadedFile::fake()->image('l.png', 300, 300)])->assertSessionHasNoErrors();
        $logo = content_image('logo');
        $this->assertNotNull($logo);
        $html = $this->get('/')->getContent();
        $this->assertSame(2, substr_count($html, 'src="'.$logo.'"'));
        $this->put('/admin/konten/identitas', ['dealer_name' => 'Dealer', 'company' => 'PT', 'remove_logo' => '1']);
    }

    public function test_halaman_kontak_menampilkan_foto_sales_utama(): void
    {
        $this->get('/kontak')->assertOk()->assertSee('class="avatar"', false);
        $this->actingAs(User::first());
        $this->put('/admin/konten/sales', ['sales_name' => 'Sendi Septiriandi', 'sales_title' => 'Sales', 'sales_photo' => UploadedFile::fake()->image('s.jpg', 400, 400)])->assertSessionHasNoErrors();
        $photo = content_image('sales_photo');
        $this->assertNotNull($photo);
        $this->get('/kontak')->assertSee('src="'.$photo.'"', false)->assertSee('Chat WhatsApp');
        $this->put('/admin/konten/sales', ['sales_name' => 'Sendi Septiriandi', 'sales_title' => 'Sales', 'remove_sales_photo' => '1']);
    }

    public function test_profil_sales_tambahan(): void
    {
        $this->get('/')->assertDontSee('team-card', false);

        $this->actingAs(User::first());
        $this->get('/admin/profil-sales')->assertOk();
        $this->get('/admin/profil-sales/create')->assertOk();
        $this->post('/admin/profil-sales', [
            'name' => 'Rina Amelia', 'title' => 'Sales Executive', 'phone' => '0813-7777-6666', 'bio' => 'Siap membantu.', 'sort' => 2, 'is_active' => '1',
            'instagram' => 'https://www.instagram.com/rina.sales/?hl=id', 'photo' => UploadedFile::fake()->image('r.jpg', 1000, 1000),
        ])->assertSessionHasNoErrors();
        $this->post('/admin/profil-sales', ['name' => 'Budi Santoso', 'phone' => '081355554444', 'sort' => 1, 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->post('/admin/profil-sales', ['name' => 'Tersembunyi', 'phone' => '081311112222']);
        $this->post('/admin/profil-sales', ['name' => 'Salah', 'phone' => 'abc'])->assertSessionHasErrors('phone');
        $this->post('/admin/profil-sales', ['name' => '', 'phone' => '081311112222'])->assertSessionHasErrors('name');

        foreach (['/', '/kontak'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertTrue(strpos($html, 'Budi Santoso') < strpos($html, 'Rina Amelia'));
            $this->assertStringNotContainsString('Tersembunyi', $html);
            $this->assertStringContainsString('https://wa.me/6281377776666?text=', $html);
            $this->assertStringContainsString('https://wa.me/6281355554444?text=', $html);
            $this->assertStringContainsString('instagram.com/rina.sales"', $html);
            $this->assertStringContainsString('Tim Sales Kami', $html);
        }
        // Sales utama tetap memakai nomor utama.
        $this->get('/')->assertSee('https://wa.me/6282116234434', false)->assertSee('Sendi Septiriandi');
        $this->assertStringContainsString(rawurlencode('Halo Kak Rina Amelia'), $this->get('/')->getContent());

        $rina = \App\Models\SalesPerson::where('name', 'Rina Amelia')->first();
        $path = public_path('uploads/'.$rina->photo);
        $this->assertFileExists($path);
        $this->put("/admin/profil-sales/{$rina->id}", ['name' => 'Rina Amelia', 'phone' => '081377776666', 'remove_photo' => '1', 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist($path);
        $this->get('/')->assertSee('class="avatar"', false);

        $this->delete("/admin/profil-sales/{$rina->id}");
        $this->assertNull($rina->fresh());
        \Illuminate\Support\Facades\File::cleanDirectory(public_path('uploads/sales'));
    }
}
