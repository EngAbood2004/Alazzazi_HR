<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::with('roles')->orderBy('name')->paginate(15),
            'roles' => Role::where('name', '!=', 'super_admin')->orderBy('label')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['integer', Rule::exists('roles', 'id')],
        ]);
        if (Role::where('name', 'super_admin')->whereIn('id', $data['role_ids'])->exists()) {
            return back()->withErrors('لا يمكن إسناد دور مدير النظام من هذه الصفحة.')->withInput();
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $user->roles()->sync($data['role_ids']);

        return back()->with('ok', 'تم إنشاء حساب المستخدم وإسناد الأدوار.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['integer', Rule::exists('roles', 'id')],
        ]);
        if (Role::where('name', 'super_admin')->whereIn('id', $data['role_ids'])->exists()) {
            return back()->withErrors('لا يمكن إسناد دور مدير النظام من هذه الصفحة.')->withInput();
        }

        if ($user->is(auth()->user()) && $user->hasRole('super_admin')) {
            return back()->withErrors('لا يمكن إزالة دور المدير الأعلى من حسابك.');
        }

        $user->roles()->sync($data['role_ids']);

        return back()->with('ok', 'تم تحديث أدوار المستخدم.');
    }
}
