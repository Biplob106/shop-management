<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeLedger;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));

        $attendance = Attendance::with('employee')
            ->whereDate('date', $date)
            ->get();

        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        $presentIds      = $attendance->pluck('employee_id');
        $absentEmployees = $employees->whereNotIn('id', $presentIds);

        return view('attendance.index', compact('date', 'attendance', 'employees', 'absentEmployees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date'        => 'required|date',
            'note'        => 'nullable|string',
        ]);

        $dayShift   = $request->has('day_shift');
        $nightShift = $request->has('night_shift');
        $halfDay    = $request->has('half_day');

        if (!$dayShift && !$nightShift && !$halfDay) {
            return back()->with('error', 'অন্তত একটি শিফট বেছে নিন।');
        }

        $employee   = Employee::findOrFail($request->employee_id);
        $wageAmount = Attendance::calculateWage($employee, $dayShift, $nightShift, $halfDay);

        $data = [
            'employee_id'  => $request->employee_id,
            'date'         => $request->date,
            'day_shift'    => $dayShift,
            'night_shift'  => $nightShift,
            'half_day'     => $halfDay,
            'wage_amount'  => $wageAmount,
            'note'         => $request->note,
        ];

        $existing = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', $request->date)
            ->first();

        if ($existing) {
            EmployeeLedger::where('type', 'wage')
                ->where('reference_id', $existing->id)
                ->update([
                    'debit' => $wageAmount,
                    'note'  => $this->shiftNote($dayShift, $nightShift, $halfDay),
                ]);
            $existing->update($data);
            $msg = 'হাজিরা আপডেট হয়েছে।';
        } else {
            $att = Attendance::create($data);

            EmployeeLedger::create([
                'employee_id'  => $employee->id,
                'date'         => $request->date,
                'type'         => 'wage',
                'reference_id' => $att->id,
                'debit'        => $wageAmount,
                'credit'       => 0,
                'note'         => $this->shiftNote($dayShift, $nightShift, $halfDay),
            ]);

            $msg = 'হাজিরা এন্ট্রি সফল হয়েছে।';
        }

        return back()->with('success', $msg);
    }

    public function destroy(Attendance $attendance)
    {
        EmployeeLedger::where('type', 'wage')
            ->where('reference_id', $attendance->id)
            ->delete();

        $attendance->delete();

        return back()->with('success', 'হাজিরা মুছে ফেলা হয়েছে।');
    }

    private function shiftNote(bool $day, bool $night, bool $half): string
    {
        $shifts = [];
        if ($day)   $shifts[] = 'দিন';
        if ($night) $shifts[] = 'রাত';
        if ($half)  $shifts[] = 'অর্ধ দিন';
        return implode(' + ', $shifts) . ' শিফট মজুরি';
    }
}