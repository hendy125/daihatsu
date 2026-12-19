<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use App\Support\SiteContent;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    /** Kolom yang tidak boleh kosong karena situs bergantung padanya. */
    private const REQUIRED = ['sales_name', 'dealer_name', 'company', 'phone', 'email', 'bank_name', 'bank_number', 'bank_holder'];

    public function edit(string $group = 'identitas')
    {
        abort_unless(config("content.$group"), 404);
        if (config("content.$group.hidden")) {
            return redirect()->route('admin.sales.main');
        }

        return view('admin.content', ['group' => $group, 'section' => config("content.$group")]);
    }

    public function update(Request $request, SiteContent $content, string $group)
    {
        $fields = config("content.$group.fields");
        abort_unless($fields, 404);

        // Terima "@nama" maupun tautan profil lengkap untuk media sosial.
        foreach (['instagram', 'tiktok'] as $social) {
            if ($request->filled($social)) {
                $value = preg_replace('~^.*\.com/~i', '', trim($request->input($social)));
                $request->merge([$social => trim(strtok($value, '?'), '@/ ')]);
            }
        }

        $rules = [];
        foreach ($fields as $key => [$label, $type]) {
            $rules[$key] = $type === 'image'
                ? ['nullable', ...ImageUploader::RULES]
                : [in_array($key, self::REQUIRED) ? 'required' : 'nullable', 'string', 'max:'.($type === 'text' ? 200 : 3000)];
        }
        if (isset($rules['slider_interval'])) {
            $rules['slider_interval'] = ['sometimes', 'required', 'integer', 'between:2,30'];
        }
        if (isset($rules['email'])) {
            $rules['email'][] = 'email';
        }
        if (isset($rules['phone'])) {
            $rules['phone'][] = 'regex:/^(\+?62|0)[0-9\- ]{8,16}$/';
        }
        foreach (['instagram', 'tiktok'] as $social) {
            if (isset($rules[$social])) {
                $rules[$social][] = 'regex:/^[A-Za-z0-9._]+$/';
            }
        }
        $request->validate($rules, [], array_map(fn ($field) => $field[0], $fields));

        foreach ($fields as $key => [, $type]) {
            if ($type !== 'image') {
                // Hanya kolom yang ikut dikirim yang diubah.
                if ($request->has($key)) {
                    $content->set($key, $request->input($key));
                }

                continue;
            }
            $old = $content->get($key);
            if ($request->hasFile($key)) {
                $content->set($key, $key === 'favicon'
                    ? ImageUploader::store($request->file($key), 'site', 256, 'png')
                    : ImageUploader::store($request->file($key), 'site', 1600));
                ImageUploader::delete($old);
            } elseif ($request->boolean("remove_$key")) {
                $content->set($key, null);
                ImageUploader::delete($old);
            }
        }

        return config("content.$group.hidden")
            ? redirect()->route('admin.sales.index')->with('ok', 'Profil sales utama disimpan.')
            : redirect()->route('admin.content', $group)->with('ok', 'Konten disimpan.');
    }
}
