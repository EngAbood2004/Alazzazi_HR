<?php

namespace App\Http\Controllers;

use App\Exports\PayrollExport;
use App\Models\Employee;
use App\Models\PayrollRun;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PayrollController extends Controller
{
    public function __construct(private PayrollService $payroll) {}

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

        $existingRun = PayrollRun::query()
            ->where('month', $data['month'])
            ->where('year', $data['year'])
            ->first();

        if ($existingRun !== null && $existingRun->status !== 'draft') {
            return redirect()->route('payroll.show', $existingRun)
                ->with('ok', 'دورة الرواتب لهذه الفترة معتمدة أو مدفوعة بالفعل. لم يتم تغييرها.');
        }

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

    public function export(PayrollRun $run): BinaryFileResponse
    {
        $fileName = sprintf('payroll_%04d_%02d.xlsx', $run->year, $run->month);

        return Excel::download(new PayrollExport($run), $fileName);
    }

    public function approve(PayrollRun $run)
    {
        $this->payroll->approve($run);

        return back()->with('ok', 'تم اعتماد الرواتب');
    }
}
