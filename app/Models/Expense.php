<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['date', 'category', 'amount', 'description'];

    protected $casts = [
        'date'   => 'date',
        'amount' => 'decimal:2'
    ];

    public function getCategoryBanglaAttribute()
    {
        return match($this->category) {
            'wood'      => 'কাঠ',
            'paint'     => 'রং',
            'iron'      => 'লোহা',
            'transport' => 'পরিবহন',
            'other'     => 'অন্যান্য',
            default     => $this->category,
        };
    }
}