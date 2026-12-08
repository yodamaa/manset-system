<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_code',
        'name',
        'description',
        'depreciation_rate',
        'custom_fields',
    ];

    protected $casts = [
        'custom_fields' => 'json',
    ];

    // Relasi
    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}