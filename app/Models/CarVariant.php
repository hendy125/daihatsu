<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarVariant extends Model
{
    protected $fillable = ['name', 'price', 'sort'];

    protected $casts = ['price' => 'integer'];
}
