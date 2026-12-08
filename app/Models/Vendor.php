<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'type', 'contact_person', 'phone', 'email', 'website',
        'address', 'tax_id', 'payment_terms', 'contacts', 'notes', 'status',
    ];

    protected $casts = [
        'payment_terms' => 'array',
        'contacts' => 'array',
    ];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
