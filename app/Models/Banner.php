<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['title', 'image', 'mobile_image', 'link', 'sort', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort')->orderBy('id');
    }

    public function imageUrl(): string
    {
        return asset('uploads/'.$this->image);
    }

    public function mobileUrl(): ?string
    {
        return $this->mobile_image ? asset('uploads/'.$this->mobile_image) : null;
    }
}
