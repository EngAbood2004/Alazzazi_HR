<?php

namespace Tests\Feature;

use App\Exports\PayrollExport;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_payroll_run_downloads_its_monthly_xlsx_statement(): void
    {
        $role = Role::create(['name' => 'super_admin', 'label' => 'System administrator']);
        $user = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password-password']);
        $user->roles()->attach($role);

        $department = Department::create(['name' => 'Operations']);
        $employee = Employee::create([
            'employee_no' => 'E-100',
            'full_name' => 'Test Employee',
            'email' => 'employee@example.test',
            'department_id' => $department->id,
            'job_title' => 'Analyst',
            'hired_at' => '2026-01-01',
            'status' => 'active',
            'basic_salary' => 2000,
            'allowances' => 100,
            'other_deductions' => 10,
        ]);
        $run = PayrollRun::create([
            'month' => 4,
            'year' => 2026,
            'status' => 'draft',
            'total_gross' => 2100,
            'total_net' => 1985,
        ]);
        $run->payslips()->create([
            'employee_id' => $employee->id,
            'basic_salary' => 2000,
            'allowances' => 100,
            'gross' => 2100,
            'social_security' => 105,
            'income_tax' => 0,
            'other_deductions' => 10,
            'net' => 1985,
        ]);
        $previousRun = PayrollRun::create([
            'month' => 3,
            'year' => 2026,
            'status' => 'approved',
            'total_gross' => 2100,
            'total_net' => 1985,
        ]);
        $previousRun->payslips()->create([
            'employee_id' => $employee->id,
            'basic_salary' => 2000,
            'allowances' => 100,
            'gross' => 2100,
            'social_security' => 105,
            'income_tax' => 0,
            'other_deductions' => 10,
            'net' => 1985,
        ]);

        $this->actingAs($user)
            ->get(route('payroll.show', $run))
            ->assertOk()
            ->assertSee(route('payroll.export', $run), false);

        $response = $this->actingAs($user)->get(route('payroll.export', $run));

        $response->assertOk()->assertDownload('payroll_2026_04.xlsx');

        $export = new PayrollExport($run);
        $payslips = $export->collection();

        $this->assertSame([
            'رقم الموظف',
            'اسم الموظف',
            'المسمى الوظيفي',
            'الراتب الأساسي',
            'البدلات',
            'الإجمالي',
            'الضمان الاجتماعي',
            'ضريبة الدخل',
            'خصومات أخرى',
            'صافي الراتب',
        ], $export->headings());
        $this->assertSame(1, $payslips->count());
        $this->assertSame([
            'E-100',
            'Test Employee',
            'Analyst',
            2000.0,
            100.0,
            2100.0,
            105.0,
            0.0,
            10.0,
            1985.0,
        ], $export->map($payslips->first()));
    }
}
