<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'location_id',
        'head_id',
        'description',
    ];

    // Relasi
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}