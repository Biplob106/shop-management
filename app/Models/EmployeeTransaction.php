<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTransaction extends Model
{
    protected $table = 'employee_transactions';

    protected $fillable = ['employee_id', 'date', 'type', 'amount', 'note'];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getTypeBanglaAttribute()
    {
        return match($this->type) {
            'advance' => 'অগ্রিম',
            'tiffin'  => 'টিফিন',
            'salary'  => 'বেতন',
            default   => $this->type,
        };
    }
}
