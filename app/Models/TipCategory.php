<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipCategory extends Model
{
    protected $fillable = ['name', 'slug'];

    public function tips()
    {
        return $this->hasMany(SecurityTip::class, 'category_id');
    }
}
