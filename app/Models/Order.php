<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'customer_id',
        'product_name',
        'order_date',
        'delivery_date',
        'total_price',
        'status',
        'note'
    ];

    protected $casts = [
        'order_date'    => 'date',
        'delivery_date' => 'date',
        'total_price'   => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(OrderPayment::class);
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function getRemainingAttribute()
    {
        return $this->total_price - $this->total_paid;
    }

    public static function generateOrderNo()
    {
        $last = static::latest()->first();
        $num  = $last ? (intval(substr($last->order_no, 4)) + 1) : 1;
        return 'ORD-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusBanglaAttribute()
    {
        return match($this->status) {
            'pending'   => 'অপেক্ষায়',
            'making'    => 'তৈরি হচ্ছে',
            'delivered' => 'ডেলিভারি হয়েছে',
            default     => $this->status,
        };
    }
}