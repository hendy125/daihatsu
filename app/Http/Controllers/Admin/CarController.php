<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarImage;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    public function index()
    {
        return view('admin.cars.index', ['cars' => Car::with('variants', 'images')->orderBy('sort')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.cars.form', ['car' => new Car(['is_active' => true, 'category' => 'mpv'])]);
    }

    public function store(Request $request)
    {
        $car = $this->save($request, new Car);

        return redirect()->route('admin.cars.edit', $car)->with('ok', 'Unit ditambahkan.');
    }

    public function edit(Car $car)
    {
        return view('admin.cars.form', ['car' => $car->load('variants', 'images')]);
    }

    public function update(Request $request, Car $car)
    {
        $this->save($request, $car);

        return redirect()->route('admin.cars.edit', $car)->with('ok', 'Perubahan disimpan.');
    }

    public function destroy(Car $car)
    {
        $car->images->each(fn ($image) => ImageUploader::delete($image->path));
        $car->delete();

        return redirect()->route('admin.cars.index')->with('ok', 'Unit dihapus.');
    }

    public function destroyImage(CarImage $image)
    {
        ImageUploader::delete($image->path);
        $image->delete();

        return back()->with('ok', 'Foto dihapus.');
    }

    public function primaryImage(CarImage $image)
    {
        CarImage::where('car_id', $image->car_id)->update(['sort' => 1]);
        $image->update(['sort' => 0]);

        return back()->with('ok', 'Foto utama diganti.');
    }

    private function save(Request $request, Car $car): Car
    {
        // Harga boleh diketik "155.700.000" atau "Rp 155.700.000".
        $variants = collect($request->input('variants', []))
            ->map(fn ($v) => [...$v, 'price' => preg_replace('/\D/', '', (string) ($v['price'] ?? ''))])
            ->filter(fn ($v) => filled($v['name'] ?? null) || filled($v['price']))
            ->all();
        $request->merge(['variants' => $variants]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(array_keys(categories()))],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'specs' => ['nullable', 'string', 'max:3000'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'variants' => ['array'],
            'variants.*.name' => ['required', 'string', 'max:150'],
            'variants.*.price' => ['required', 'integer', 'min:1000000'],
            'variants.*.delete' => ['nullable'],
            'photos' => ['array', 'max:10'],
            'photos.*' => ImageUploader::RULES,
        ]);

        DB::transaction(function () use ($request, $car, $data) {
            $car->fill([
                ...collect($data)->except('variants', 'photos', 'sort')->all(),
                'sort' => $data['sort'] ?? 0,
                'is_active' => $request->boolean('is_active'),
                'is_featured' => $request->boolean('is_featured'),
            ]);
            // Slug hanya dibuat sekali agar URL yang sudah terindeks tidak berubah.
            if (! $car->exists) {
                $base = Str::slug($data['name']) ?: 'unit';
                $slug = $base;
                for ($i = 2; Car::where('slug', $slug)->exists(); $i++) {
                    $slug = "$base-$i";
                }
                $car->slug = $slug;
            }
            $car->save();

            $position = 0;
            foreach ($data['variants'] ?? [] as $key => $row) {
                // Kunci "v12" = varian lama dengan id 12, "n0" = baris baru.
                $variant = str_starts_with((string) $key, 'v') ? $car->variants()->find(substr($key, 1)) : null;
                if (! empty($row['delete'])) {
                    $variant?->delete();

                    continue;
                }
                $values = ['name' => $row['name'], 'price' => $row['price'], 'sort' => $position++];
                $variant ? $variant->update($values) : $car->variants()->create($values);
            }
        });

        foreach ($request->file('photos', []) as $photo) {
            $car->images()->create(['path' => ImageUploader::store($photo, 'cars'), 'sort' => 1]);
        }

        return $car;
    }
}
