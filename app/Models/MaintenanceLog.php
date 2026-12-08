<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'asset_id',
        'maintenance_schedule_id',
        'user_id',
        'vendor_name',
        'maintenance_date',
        'maintenance_type',
        'status',
        'work_description',
        'action_taken',
        'parts_used',
        'actual_hours',
        'actual_cost',
        'technician_name',
        'technician_contact',
        'next_suggested_date',
        'photos',
        'documents',
        'notes',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'next_suggested_date' => 'date',
        'actual_hours' => 'decimal:2',
        'actual_cost' => 'decimal:2',
        'photos' => 'array',
        'documents' => 'array',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function schedule()
    {
        return $this->belongsTo(MaintenanceSchedule::class, 'maintenance_schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
