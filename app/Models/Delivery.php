<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = ['photo', 'caption', 'delivered_at'];

    protected $casts = ['delivered_at' => 'date'];

    public function url(): string
    {
        return asset('uploads/'.$this->photo);
    }
}
