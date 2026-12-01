<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'date' => ['nullable', 'date', 'before_or_equal:today'],
        ]);
        $date = $data['date'] ?? now()->toDateString();
        $employees = Employee::with('department')->where('status', '!=', 'terminated')->orderBy('full_name')->get();
        $records = AttendanceRecord::whereDate('attendance_date', $date)->get()->keyBy('employee_id');

        return view('attendance.index', compact('date', 'employees', 'records'));
    }

    public function save(Request $request, Employee $employee): RedirectResponse
    {
        abort_if($employee->status === 'terminated', 422, 'لا يمكن تسجيل حضور موظف منتهي الخدمة.');

        $data = $request->validate([
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in(['present', 'late', 'absent', 'leave'])],
            'check_in' => ['nullable', 'date_format:H:i', 'required_if:status,present,late'],
            'check_out' => ['nullable', 'date_format:H:i', 'after_or_equal:check_in'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (in_array($data['status'], ['absent', 'leave'], true)) {
            $data['check_in'] = null;
            $data['check_out'] = null;
        }

        AttendanceRecord::updateOrCreate(
            ['employee_id' => $employee->id, 'attendance_date' => $data['attendance_date']],
            $data
        );

        return redirect()->route('attendance.index', ['date' => $data['attendance_date']])
            ->with('ok', 'تم حفظ سجل الحضور.');
    }
}
