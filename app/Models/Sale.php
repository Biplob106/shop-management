<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'customer_id',
        'date',
        'product_name',
        'qty',
        'price',
        'total',
        'note'
    ];

    protected $casts = [
        'date'  => 'date',
        'price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}