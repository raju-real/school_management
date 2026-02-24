<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = ['title', 'image', 'link', 'order', 'is_active'];

    protected static function booted()
    {
        static::saved(fn () => cache()->forget('frontend_sliders'));
        static::deleted(fn () => cache()->forget('frontend_sliders'));
    }
}
