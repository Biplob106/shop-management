<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendances';

    protected $fillable = [
        'employee_id',
        'date',
        'day_shift',
        'night_shift',
        'half_day',
        'wage_amount',
        'note'
    ];

    protected $casts = [
        'date'        => 'date',
        'day_shift'   => 'boolean',
        'night_shift' => 'boolean',
        'half_day'    => 'boolean',
        'wage_amount' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public static function calculateWage(Employee $employee, bool $dayShift, bool $nightShift, bool $halfDay): float
    {
        $wage = 0;
        if ($dayShift)   $wage += $employee->daily_wage;
        if ($nightShift) $wage += $employee->daily_wage / 2;
        if ($halfDay)    $wage += $employee->daily_wage / 2;
        return $wage;
    }

    public function getShiftLabelAttribute(): string
    {
        $shifts = [];
        if ($this->day_shift)   $shifts[] = 'দিন';
        if ($this->night_shift) $shifts[] = 'রাত';
        if ($this->half_day)    $shifts[] = 'অর্ধ দিন';
        return implode(' + ', $shifts) ?: '—';
    }

    public function getShiftBadgeAttribute(): string
    {
        $badges = [];
        if ($this->day_shift)   $badges[] = '<span class="badge badge-success">দিন</span>';
        if ($this->night_shift) $badges[] = '<span class="badge badge-warning">রাত</span>';
        if ($this->half_day)    $badges[] = '<span class="badge badge-gray">অর্ধ দিন</span>';
        return implode(' ', $badges) ?: '—';
    }
}