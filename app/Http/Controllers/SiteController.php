<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Car;
use App\Models\Delivery;
use App\Models\PriceImage;
use App\Models\Promo;
use App\Models\SalesPerson;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'banners' => Banner::active()->get(),
            'team' => SalesPerson::active()->get(),
            'promos' => Promo::running()->take(3)->get(),
            'featured' => Car::active()->where('is_featured', true)->with('variants', 'images')->get(),
            'deliveries' => Delivery::latest('delivered_at')->latest('id')->take(4)->get(),
        ]);
    }

    public function cars(Request $request)
    {
        $category = $request->query('kategori');
        $categories = categories();
        abort_if($category !== null && ! array_key_exists((string) $category, $categories), 404);

        return view('site.cars', [
            'category' => $category,
            'cars' => Car::active()->when($category, fn ($q) => $q->where('category', $category))
                ->with('variants', 'images')->get(),
        ]);
    }

    public function car(Car $car)
    {
        abort_unless($car->is_active, 404);
        $car->load('variants', 'images');

        return view('site.car', [
            'car' => $car,
            'others' => Car::active()->where('category', $car->category)->whereKeyNot($car->id)
                ->with('variants', 'images')->take(3)->get(),
        ]);
    }

    public function prices()
    {
        $images = PriceImage::active()->get();

        return view('site.prices', [
            'cars' => Car::active()->with('variants')->get(),
            'images' => $images,
            // Tanpa foto aktif, daftar teks selalu tampil agar halaman tidak kosong.
            'showText' => $images->isEmpty() || content('prices_show_text') !== '0',
        ]);
    }

    public function promos()
    {
        return view('site.promos', ['promos' => Promo::running()->get()]);
    }

    public function promo(Promo $promo)
    {
        abort_unless(Promo::running()->whereKey($promo->id)->exists(), 404);

        return view('site.promo', ['promo' => $promo]);
    }

    public function gallery()
    {
        return view('site.gallery', ['deliveries' => Delivery::latest('delivered_at')->latest('id')->paginate(12)]);
    }

    public function contact()
    {
        return view('site.contact', ['team' => SalesPerson::active()->get()]);
    }

    public function sitemap()
    {
        $urls = collect([route('home'), route('cars'), route('prices'), route('promos'), route('simulation'), route('gallery'), route('contact')])
            ->merge(Car::active()->get()->map(fn ($c) => route('car', $c->slug)))
            ->merge(Promo::running()->get()->map(fn ($p) => route('promo', $p->slug)));

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nSitemap: ".route('sitemap')."\n")
            ->header('Content-Type', 'text/plain');
    }
}
