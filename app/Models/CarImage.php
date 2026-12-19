<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarImage extends Model
{
    protected $fillable = ['path', 'sort'];

    public function url(): string
    {
        return asset('uploads/'.$this->path);
    }
}
