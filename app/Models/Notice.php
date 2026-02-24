<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = ['title', 'description', 'pdf_file', 'is_active'];

    protected static function booted()
    {
        static::saved(function () {
            cache()->forget('frontend_notices');
            cache()->forget('frontend_notices_all');
        });
        static::deleted(function () {
            cache()->forget('frontend_notices');
            cache()->forget('frontend_notices_all');
        });
    }
}
