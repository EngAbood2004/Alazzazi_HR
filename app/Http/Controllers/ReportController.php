<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\PayrollRun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dates = $request->validate([
            'from' => ['nullable', 'date', 'before_or_equal:today'],
            'to' => ['nullable', 'date', 'before_or_equal:today'],
        ]);
        $from = $dates['from'] ?? now()->startOfMonth()->toDateString();
        $to = $dates['to'] ?? now()->toDateString();
        abort_if($from > $to, 422, 'تاريخ البداية يجب أن يسبق تاريخ النهاية.');

        $attendance = AttendanceRecord::query()
            ->select('employee_id')
            ->selectRaw("COUNT(*) as recorded_days")
            ->selectRaw("SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days")
            ->selectRaw("SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days")
            ->selectRaw("SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days")
            ->selectRaw("SUM(CASE WHEN status = 'leave' THEN 1 ELSE 0 END) as leave_days")
            ->whereBetween('attendance_date', [$from, $to])
            ->with('employee.department')
            ->groupBy('employee_id')
            ->orderByDesc('absent_days')
            ->orderBy('employee_id')
            ->get();

        $summary = [
            'present' => AttendanceRecord::whereBetween('attendance_date', [$from, $to])->where('status', 'present')->count(),
            'late' => AttendanceRecord::whereBetween('attendance_date', [$from, $to])->where('status', 'late')->count(),
            'absent' => AttendanceRecord::whereBetween('attendance_date', [$from, $to])->where('status', 'absent')->count(),
            'leave' => AttendanceRecord::whereBetween('attendance_date', [$from, $to])->where('status', 'leave')->count(),
        ];
        $payrollRuns = PayrollRun::orderByDesc('year')->orderByDesc('month')->limit(6)->get();

        return view('reports.index', compact('attendance', 'from', 'to', 'summary', 'payrollRuns'));
    }
}
