<?php

namespace App\Http\Controllers;

use App\Models\PayrollRun;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\Employee;

class PayrollController extends Controller
{
    public function __construct(private PayrollService $payroll)
    {
    }

    public function index()
    {
        $runs = PayrollRun::latest('year')->latest('month')->get();

        return view('payroll.index', compact('runs'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        if (! Employee::where('status', 'active')->exists()) {
            throw ValidationException::withMessages([
                'month' => 'لا يمكن توليد الرواتب قبل تسجيل موظف نشط واحد على الأقل.',
            ]);
        }

        $run = $this->payroll->generate($data['month'], $data['year']);

        return redirect()->route('payroll.show', $run)->with('ok', 'تم توليد الرواتب');
    }

    public function show(PayrollRun $run)
    {
        $run->load('payslips.employee');

        return view('payroll.show', compact('run'));
    }

    public function approve(PayrollRun $run)
    {
        $this->payroll->approve($run);

        return back()->with('ok', 'تم اعتماد الرواتب');
    }
}
