<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PromoController extends Controller
{
    public function index()
    {
        return view('admin.promos.index', ['promos' => Promo::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.promos.form', ['promo' => new Promo(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $this->save($request, new Promo);

        return redirect()->route('admin.promos.index')->with('ok', 'Promo ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.form', ['promo' => $promo]);
    }

    public function update(Request $request, Promo $promo)
    {
        $this->save($request, $promo);

        return redirect()->route('admin.promos.index')->with('ok', 'Promo disimpan.');
    }

    public function destroy(Promo $promo)
    {
        ImageUploader::delete($promo->banner);
        $promo->delete();

        return back()->with('ok', 'Promo dihapus.');
    }

    private function save(Request $request, Promo $promo): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'summary' => ['required', 'string', 'max:300'],
            'body' => ['nullable', 'string', 'max:5000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', ...($request->filled('starts_at') ? ['after_or_equal:starts_at'] : [])],
            'photo' => ['nullable', ...ImageUploader::RULES],
        ]);

        $promo->fill([...collect($data)->except('photo')->all(), 'is_active' => $request->boolean('is_active')]);
        if (! $promo->exists) {
            $promo->slug = (Str::slug($data['title']) ?: 'promo').'-'.Str::lower(Str::random(5));
        }
        if ($request->hasFile('photo')) {
            ImageUploader::delete($promo->banner);
            $promo->banner = ImageUploader::store($request->file('photo'), 'promos');
        }
        $promo->save();
    }
}
