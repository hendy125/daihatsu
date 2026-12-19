<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalesPerson;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class SalesPersonController extends Controller
{
    public function index()
    {
        return view('admin.sales.index', ['people' => SalesPerson::orderBy('sort')->orderBy('id')->get()]);
    }

    /** Form profil sales utama (datanya disimpan sebagai konten situs). */
    public function main()
    {
        return view('admin.sales.main', ['section' => config('content.sales')]);
    }

    public function create()
    {
        return view('admin.sales.form', ['person' => new SalesPerson(['is_active' => true, 'sort' => (int) SalesPerson::max('sort') + 1])]);
    }

    public function store(Request $request)
    {
        $this->save($request, new SalesPerson);

        return redirect()->route('admin.sales.index')->with('ok', 'Profil sales ditambahkan.');
    }

    public function edit(SalesPerson $salesPerson)
    {
        return view('admin.sales.form', ['person' => $salesPerson]);
    }

    public function update(Request $request, SalesPerson $salesPerson)
    {
        $this->save($request, $salesPerson);

        return redirect()->route('admin.sales.index')->with('ok', 'Profil sales disimpan.');
    }

    public function destroy(SalesPerson $salesPerson)
    {
        ImageUploader::delete($salesPerson->photo);
        $salesPerson->delete();

        return back()->with('ok', 'Profil sales dihapus.');
    }

    private function save(Request $request, SalesPerson $person): void
    {
        // Terima "@nama" maupun tautan profil lengkap.
        foreach (['instagram', 'tiktok'] as $social) {
            if ($request->filled($social)) {
                $value = preg_replace('~^.*\.com/~i', '', trim($request->input($social)));
                $request->merge([$social => trim(strtok($value, '?'), '@/ ')]);
            }
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'phone' => ['required', 'regex:/^(\+?62|0)[0-9\- ]{8,16}$/'],
            'instagram' => ['nullable', 'regex:/^[A-Za-z0-9._]+$/', 'max:60'],
            'tiktok' => ['nullable', 'regex:/^[A-Za-z0-9._]+$/', 'max:60'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo' => ['nullable', ...ImageUploader::RULES],
        ], [], ['name' => 'Nama', 'title' => 'Jabatan', 'bio' => 'Perkenalan', 'phone' => 'Nomor WhatsApp', 'photo' => 'Foto', 'sort' => 'Urutan']);

        $person->fill([
            ...collect($data)->except('photo', 'sort')->all(),
            'sort' => $data['sort'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);
        if ($request->hasFile('photo')) {
            ImageUploader::delete($person->photo);
            $person->photo = ImageUploader::store($request->file('photo'), 'sales', 800);
        } elseif ($request->boolean('remove_photo')) {
            ImageUploader::delete($person->photo);
            $person->photo = null;
        }
        $person->save();
    }
}
