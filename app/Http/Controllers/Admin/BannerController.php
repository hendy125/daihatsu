<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.banners.form', ['banner' => new Banner(['is_active' => true, 'sort' => (int) Banner::max('sort') + 1])]);
    }

    public function store(Request $request)
    {
        $this->save($request, new Banner);

        return redirect()->route('admin.banners.index')->with('ok', 'Banner ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', ['banner' => $banner]);
    }

    public function update(Request $request, Banner $banner)
    {
        $this->save($request, $banner);

        return redirect()->route('admin.banners.index')->with('ok', 'Banner disimpan.');
    }

    public function destroy(Banner $banner)
    {
        ImageUploader::delete($banner->image);
        ImageUploader::delete($banner->mobile_image);
        $banner->delete();

        return back()->with('ok', 'Banner dihapus.');
    }

    private function save(Request $request, Banner $banner): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'link' => ['nullable', 'string', 'max:500', 'regex:~^(https?://|/)\S*$~i'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo' => [$banner->exists ? 'nullable' : 'required', ...ImageUploader::RULES],
            'mobile_photo' => ['nullable', ...ImageUploader::RULES],
        ], ['link.regex' => 'Tautan harus diawali https://, http://, atau / (halaman di situs ini).'], ['photo' => 'Foto banner', 'mobile_photo' => 'Foto versi HP', 'link' => 'Tautan', 'sort' => 'Urutan']);

        $banner->fill([
            'title' => $data['title'],
            'link' => $data['link'] ?? null,
            'sort' => $data['sort'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);
        if ($request->hasFile('photo')) {
            ImageUploader::delete($banner->image);
            $banner->image = ImageUploader::store($request->file('photo'), 'banners', 2000);
        }
        if ($request->hasFile('mobile_photo')) {
            ImageUploader::delete($banner->mobile_image);
            $banner->mobile_image = ImageUploader::store($request->file('mobile_photo'), 'banners', 900);
        } elseif ($request->boolean('remove_mobile_photo')) {
            ImageUploader::delete($banner->mobile_image);
            $banner->mobile_image = null;
        }
        $banner->save();
    }
}
