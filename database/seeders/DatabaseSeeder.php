<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissionLabels = [
            'dashboard.view' => 'عرض لوحة التحكم',
            'employees.view' => 'عرض الموظفين',
            'employees.create' => 'إضافة موظفين',
            'employees.update' => 'تعديل بيانات الموظفين',
            'employees.delete' => 'حذف الموظفين',
            'payroll.view' => 'عرض الرواتب',
            'payroll.manage' => 'إدارة الرواتب واعتمادها',
            'attendance.view' => 'عرض سجلات الحضور',
            'attendance.manage' => 'تسجيل وتعديل الحضور',
            'reports.view' => 'عرض التقارير',
            'organizations.view' => 'عرض المؤسسات والجمعيات',
            'organizations.manage' => 'إدارة المؤسسات والجمعيات',
            'users.manage' => 'إدارة حسابات المستخدمين',
            'roles.manage' => 'إدارة الأدوار والصلاحيات',
        ];
        $permissions = collect($permissionLabels)->map(
            fn ($label, $name) => Permission::firstOrCreate(['name' => $name], ['label' => $label])
        );

        $roles = [
            'super_admin' => ['label' => 'مدير النظام', 'permissions' => $permissions->keys()->all()],
            'hr_manager' => ['label' => 'مدير الموارد البشرية', 'permissions' => ['dashboard.view', 'employees.view', 'employees.create', 'employees.update', 'employees.delete', 'attendance.view', 'attendance.manage', 'reports.view', 'organizations.view', 'organizations.manage', 'users.manage']],
            'hr_staff' => ['label' => 'موظف موارد بشرية', 'permissions' => ['dashboard.view', 'employees.view', 'employees.create', 'employees.update', 'attendance.view', 'attendance.manage', 'reports.view', 'organizations.view', 'organizations.manage']],
            'payroll_manager' => ['label' => 'مدير الرواتب', 'permissions' => ['dashboard.view', 'payroll.view', 'payroll.manage', 'reports.view', 'organizations.view']],
            'viewer' => ['label' => 'مشاهد فقط', 'permissions' => ['dashboard.view', 'employees.view', 'payroll.view', 'attendance.view', 'reports.view', 'organizations.view']],
        ];
        foreach ($roles as $name => $roleData) {
            $role = Role::firstOrCreate(['name' => $name], ['label' => $roleData['label']]);
            $role->update(['label' => $roleData['label']]);
            $role->permissions()->sync($permissions->only($roleData['permissions'])->pluck('id'));
        }

        $departments = collect(['الإدارة', 'المالية', 'الموارد البشرية', 'المبيعات', 'التقنية'])
            ->map(fn ($name) => Department::firstOrCreate(['name' => $name]));

        foreach (range(1, 30) as $i) {
            Employee::firstOrCreate(['employee_no' => 'E' . str_pad($i, 4, '0', STR_PAD_LEFT)], [
                'full_name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'phone' => fake()->phoneNumber(),
                'department_id' => $departments->random()->id,
                'job_title' => fake()->jobTitle(),
                'hired_at' => fake()->dateTimeBetween('-5 years')->format('Y-m-d'),
                'status' => 'active',
                'basic_salary' => rand(1500, 6000),
                'allowances' => rand(0, 800),
                'other_deductions' => 0,
            ]);
        }
    }
}
