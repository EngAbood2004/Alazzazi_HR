<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::with('department')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('full_name', 'like', "%$search%")
                        ->orWhere('employee_no', 'like', "%$search%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.form', ['employee' => new Employee(), 'departments' => Department::all()]);
    }

    public function store(Request $request)
    {
        $this->save($request);

        return redirect()->route('employees.index')->with('ok', 'تمت إضافة الموظف');
    }

    public function edit(Employee $employee)
    {
        return view('employees.form', ['employee' => $employee, 'departments' => Department::all()]);
    }

    public function update(Request $request, Employee $employee)
    {
        $this->save($request, $employee);

        return redirect()->route('employees.index')->with('ok', 'تم تحديث البيانات');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->payslips()->exists()) {
            return back()->withErrors('لا يمكن حذف موظف له رواتب سابقة، غيّر حالته إلى "منتهي".');
        }

        $employee->delete();

        return back()->with('ok', 'تم الحذف');
    }

    private function save(Request $request, ?Employee $employee = null): void
    {
        $data = $request->validate($this->rules($employee?->id));
        $data['allowances'] ??= 0;
        $data['other_deductions'] ??= 0;

        if ($employee) {
            $employee->update($data);
        } else {
            Employee::create($data);
        }
    }

    private function rules(?int $id = null): array
    {
        return [
            'employee_no' => ['required', 'string', 'max:30', Rule::unique('employees', 'employee_no')->ignore($id)],
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('employees', 'email')->ignore($id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['required', 'exists:departments,id'],
            'job_title' => ['required', 'string', 'max:120'],
            'hired_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'on_leave', 'terminated'])],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'other_deductions' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
