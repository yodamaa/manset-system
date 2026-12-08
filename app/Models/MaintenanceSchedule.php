<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'asset_id',
        'schedule_type',
        'next_maintenance_date',
        'frequency_value',
        'frequency_unit',
        'maintenance_type',
        'description',
        'assigned_to',
        'estimated_hours',
        'estimated_cost',
        'status',
        'notes',
    ];

    protected $casts = [
        'next_maintenance_date' => 'date',
        'estimated_hours' => 'decimal:2',
        'estimated_cost' => 'decimal:2',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function logs()
    {
        return $this->hasMany(MaintenanceLog::class, 'maintenance_schedule_id');
    }
}
