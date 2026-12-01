<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_attendance_updates_the_employee_day_instead_of_creating_duplicates(): void
    {
        $admin = $this->createAdmin();
        $employee = $this->createEmployee();
        $date = now()->toDateString();

        $this->actingAs($admin)->post(route('attendance.save', $employee), [
            'attendance_date' => $date,
            'status' => 'present',
            'check_in' => '08:00',
            'check_out' => '16:00',
        ])->assertRedirect(route('attendance.index', ['date' => $date]));

        $this->post(route('attendance.save', $employee), [
            'attendance_date' => $date,
            'status' => 'late',
            'check_in' => '09:00',
            'check_out' => '16:00',
        ])->assertRedirect(route('attendance.index', ['date' => $date]));

        $this->assertDatabaseCount('attendance_records', 1);
        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $employee->id,
            'attendance_date' => $date,
            'status' => 'late',
        ]);
    }

    public function test_users_without_attendance_permission_are_forbidden(): void
    {
        $role = Role::create(['name' => 'viewer_test', 'label' => 'Viewer']);
        $user = User::create(['name' => 'Viewer', 'email' => 'viewer@example.test', 'password' => 'password-password']);
        $user->roles()->attach($role);

        $this->actingAs($user)->get(route('attendance.index'))->assertForbidden();
    }

    public function test_payroll_generation_requires_at_least_one_active_employee(): void
    {
        $admin = $this->createAdmin();
        $this->createEmployee(['status' => 'terminated']);

        $this->actingAs($admin)->post(route('payroll.generate'), [
            'month' => 1,
            'year' => now()->year,
        ])->assertSessionHasErrors('month');

        $this->assertDatabaseCount('payroll_runs', 0);
    }

    public function test_draft_payroll_can_be_recalculated_without_duplicate_payslips(): void
    {
        $admin = $this->createAdmin();
        $employee = $this->createEmployee(['basic_salary' => 2000, 'allowances' => 100]);

        $this->actingAs($admin)->post(route('payroll.generate'), [
            'month' => 1,
            'year' => now()->year,
        ])->assertRedirect();

        $employee->update(['basic_salary' => 3000]);

        $this->post(route('payroll.generate'), [
            'month' => 1,
            'year' => now()->year,
        ])->assertRedirect();

        $run = PayrollRun::firstOrFail();
        $this->assertDatabaseCount('payslips', 1);
        $this->assertSame(3100.0, (float) $run->fresh()->total_gross);
        $this->assertSame(3000.0, (float) $run->payslips()->firstOrFail()->basic_salary);
    }

    public function test_generating_an_approved_period_opens_existing_payroll_without_replacing_payslips(): void
    {
        $admin = $this->createAdmin();
        $employee = $this->createEmployee();
        $run = PayrollRun::create([
            'month' => 12,
            'year' => 2026,
            'status' => 'approved',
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

        $response = $this->actingAs($admin)->post(route('payroll.generate'), [
            'month' => 12,
            'year' => 2026,
        ]);

        $response->assertRedirect(route('payroll.show', $run))
            ->assertSessionHas('ok', 'دورة الرواتب لهذه الفترة معتمدة أو مدفوعة بالفعل. لم يتم تغييرها.');
        $this->assertDatabaseCount('payslips', 1);
        $this->assertDatabaseHas('payroll_runs', [
            'id' => $run->id,
            'status' => 'approved',
            'total_net' => 1985,
        ]);
    }

    public function test_language_preference_is_saved_and_translates_first_run_page(): void
    {
        $this->post(route('language.update'), ['locale' => 'en'])->assertRedirect();

        $this->get(route('setup'))->assertOk()->assertSee('Create system administrator');
    }

    private function createAdmin(): User
    {
        $role = Role::create(['name' => 'super_admin', 'label' => 'System administrator']);
        $user = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password-password']);
        $user->roles()->attach($role);

        return $user;
    }

    private function createEmployee(array $overrides = []): Employee
    {
        $department = Department::create(['name' => 'Operations']);

        return Employee::create(array_merge([
            'employee_no' => 'E0001',
            'full_name' => 'Test Employee',
            'email' => 'employee@example.test',
            'department_id' => $department->id,
            'job_title' => 'Analyst',
            'hired_at' => now()->toDateString(),
            'status' => 'active',
            'basic_salary' => 2000,
            'allowances' => 100,
            'other_deductions' => 0,
        ], $overrides));
    }
}
