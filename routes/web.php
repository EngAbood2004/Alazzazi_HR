<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(LocaleController::class)->group(function () {
    Route::post('/language', [LocaleController::class, 'update'])->name('language.update');

    Route::middleware('guest')->group(function () {
        Route::get('/setup', [AuthController::class, 'setup'])->name('setup');
        Route::post('/setup', [AuthController::class, 'storeSetup'])->middleware('throttle:5,1')->name('setup.store');
        Route::get('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');

        Route::get('/employees', [EmployeeController::class, 'index'])->middleware('permission:employees.view')->name('employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->middleware('permission:employees.create')->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->middleware('permission:employees.create')->name('employees.store');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->middleware('permission:employees.update')->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->middleware('permission:employees.update')->name('employees.update');
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->middleware('permission:employees.delete')->name('employees.destroy');

        Route::get('/payroll', [PayrollController::class, 'index'])->middleware('permission:payroll.view')->name('payroll.index');
        Route::post('/payroll/generate', [PayrollController::class, 'generate'])->middleware('permission:payroll.manage')->name('payroll.generate');
        Route::get('/payroll/{run}', [PayrollController::class, 'show'])->middleware('permission:payroll.view')->name('payroll.show');
        Route::get('/payroll/{run}/export', [PayrollController::class, 'export'])->middleware('permission:payroll.view')->name('payroll.export');
        Route::post('/payroll/{run}/approve', [PayrollController::class, 'approve'])->middleware('permission:payroll.manage')->name('payroll.approve');

        Route::get('/attendance', [AttendanceController::class, 'index'])->middleware('permission:attendance.view')->name('attendance.index');
        Route::post('/attendance/{employee}', [AttendanceController::class, 'save'])->middleware('permission:attendance.manage')->name('attendance.save');

        Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');

        Route::get('/organizations', [OrganizationController::class, 'index'])->middleware('permission:organizations.view')->name('organizations.index');
        Route::middleware('permission:organizations.manage')->group(function () {
            Route::get('/organizations/create', [OrganizationController::class, 'create'])->name('organizations.create');
            Route::post('/organizations', [OrganizationController::class, 'store'])->name('organizations.store');
            Route::get('/organizations/{organization}/edit', [OrganizationController::class, 'edit'])->name('organizations.edit');
            Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])->name('organizations.update');
            Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])->name('organizations.destroy');
        });

        Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.manage')->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.manage')->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.manage')->name('users.update');

        Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.manage')->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles.manage')->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles.manage')->name('roles.update');
    });
});
