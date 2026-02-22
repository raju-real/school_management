<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeType extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'default_amount', 'is_active'];

    public function collections()
    {
        return $this->hasMany(FeeCollection::class);
    }
}
