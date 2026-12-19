<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = ['title', 'slug', 'summary', 'body', 'banner', 'starts_at', 'ends_at', 'is_active'];

    protected $casts = ['starts_at' => 'date', 'ends_at' => 'date', 'is_active' => 'boolean'];

    /** Promo yang aktif dan sedang dalam periode berlaku. */
    public function scopeRunning(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today))
            ->latest('id');
    }

    public function bannerUrl(): ?string
    {
        return $this->banner ? asset('uploads/'.$this->banner) : null;
    }
}
