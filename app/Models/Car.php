<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = ['name', 'slug', 'category', 'tagline', 'description', 'specs', 'is_featured', 'is_active', 'sort'];

    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function variants(): HasMany
    {
        return $this->hasMany(CarVariant::class)->orderBy('sort')->orderBy('price');
    }

    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class)->orderBy('sort')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort')->orderBy('name');
    }

    public function startingPrice(): ?int
    {
        return $this->variants->min('price');
    }

    public function photoUrl(): string
    {
        $image = $this->images->first();

        return $image ? $image->url() : asset('img/car-placeholder.svg');
    }

    public function categoryLabel(): string
    {
        return categories()[$this->category] ?? $this->category;
    }

    /** @return array<int, array{0: string, 1: string}> */
    public function specList(): array
    {
        return collect(preg_split('/\R/', (string) $this->specs))
            ->filter(fn ($line) => str_contains($line, ':'))
            ->map(fn ($line) => array_map('trim', explode(':', $line, 2)))
            ->values()->all();
    }
}
