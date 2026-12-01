<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollRun;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $depts = Department::withCount(['employees' => fn ($q) => $q->where('status', 'active')])->get();
        $runs = PayrollRun::latest('year')->latest('month')->take(6)->get()->reverse()->values();

        return view('dashboard', [
            'totalEmployees' => Employee::where('status', 'active')->count(),
            'monthlyPayroll' => Employee::where('status', 'active')->sum(DB::raw('basic_salary + allowances')),
            'onLeave' => Employee::where('status', 'on_leave')->count(),
            'deptLabels' => $depts->pluck('name'),
            'deptCounts' => $depts->pluck('employees_count'),
            'runLabels' => $runs->map(fn ($r) => "{$r->month}/{$r->year}"),
            'runGross' => $runs->map(fn ($r) => (float) $r->total_gross),
            'runNet' => $runs->map(fn ($r) => (float) $r->total_net),
        ]);
    }
}
