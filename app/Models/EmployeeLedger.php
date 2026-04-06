<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeLedger extends Model
{
    protected $table = 'employee_ledgers';

    protected $fillable = [
        'employee_id',
        'date',
        'type',
        'reference_id',
        'debit',
        'credit',
        'note'
    ];

    protected $casts = [
        'date'   => 'date',
        'debit'  => 'decimal:2',
        'credit' => 'decimal:2'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}