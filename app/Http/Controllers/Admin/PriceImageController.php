<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PriceImage;
use App\Support\ImageUploader;
use App\Support\SiteContent;
use Illuminate\Http\Request;

class PriceImageController extends Controller
{
    public function index()
    {
        return view('admin.price-images.index', [
            'images' => PriceImage::orderBy('sort')->orderBy('id')->get(),
            'showText' => content('prices_show_text') !== '0',
        ]);
    }

    public function create()
    {
        return view('admin.price-images.form', ['image' => new PriceImage(['is_active' => true, 'sort' => (int) PriceImage::max('sort') + 1])]);
    }

    public function store(Request $request)
    {
        $this->save($request, new PriceImage);

        return redirect()->route('admin.price-images.index')->with('ok', 'Foto harga ditambahkan.');
    }

    public function edit(PriceImage $priceImage)
    {
        return view('admin.price-images.form', ['image' => $priceImage]);
    }

    public function update(Request $request, PriceImage $priceImage)
    {
        $this->save($request, $priceImage);

        return redirect()->route('admin.price-images.index')->with('ok', 'Foto harga disimpan.');
    }

    public function destroy(PriceImage $priceImage)
    {
        ImageUploader::delete($priceImage->image);
        $priceImage->delete();

        return back()->with('ok', 'Foto harga dihapus.');
    }

    /** Tampilkan / sembunyikan daftar harga berbentuk teks. Datanya tidak pernah dihapus. */
    public function toggleText(Request $request, SiteContent $content)
    {
        $show = $request->boolean('show_text');
        $content->set('prices_show_text', $show ? '1' : '0');

        $note = ($show || PriceImage::active()->exists())
            ? ''
            : ' Karena belum ada foto harga aktif, daftar teks tetap ditampilkan sampai Anda mengaktifkan foto.';

        return back()->with('ok', ($show ? 'Daftar harga teks ditampilkan.' : 'Daftar harga teks disembunyikan.').$note);
    }

    private function save(Request $request, PriceImage $priceImage): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo' => [$priceImage->exists ? 'nullable' : 'required', ...ImageUploader::RULES],
        ], [], ['photo' => 'Foto harga', 'sort' => 'Urutan', 'title' => 'Judul']);

        $priceImage->fill([
            'title' => $data['title'],
            'sort' => $data['sort'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);
        if ($request->hasFile('photo')) {
            ImageUploader::delete($priceImage->image);
            // Lebar besar dan kualitas tinggi supaya angka pada daftar harga tetap terbaca.
            $priceImage->image = ImageUploader::store($request->file('photo'), 'prices', 2400, 'webp', 92);
        }
        $priceImage->save();
    }
}
