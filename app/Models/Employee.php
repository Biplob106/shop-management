<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['name', 'phone', 'role', 'daily_wage', 'join_date', 'status'];

    protected $casts = [
        'join_date' => 'date',
        'daily_wage' => 'decimal:2'
    ];

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function transactions()
    {
        return $this->hasMany(EmployeeTransaction::class);
    }

    public function ledger()
    {
        return $this->hasMany(EmployeeLedger::class);
    }

    public function getTotalWageAttribute()
    {
        return $this->ledger()->where('type', 'wage')->sum('debit');
    }

    public function getTotalCreditAttribute()
    {
        return $this->ledger()->sum('credit');
    }

    public function getDueAttribute()
    {
        return $this->ledger()->sum('debit') - $this->ledger()->sum('credit');
    }

    public function getRoleBanglaAttribute()
    {
        return match($this->role) {
            'carpenter'  => 'কারপেন্টার',
            'designer'   => 'ডিজাইনার',
            'varnish'    => 'ভার্নিশ',
            'helper'     => 'হেল্পার',
            'polisher'   => 'পলিশার',
            'iron_work'  => 'লোহার কাজ',
            default      => $this->role,
        };
    }
}
