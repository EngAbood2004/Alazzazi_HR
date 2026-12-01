<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('roles.index', [
            'roles' => Role::with('permissions')->where('name', '!=', 'super_admin')->orderBy('label')->get(),
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'name' => ['required', 'alpha_dash', 'max:100', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::create(['label' => $data['label'], 'name' => $data['name']]);
        $role->permissions()->sync($data['permissions'] ?? []);

        return back()->with('ok', 'تم إنشاء الدور.');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->name === 'super_admin', 403);

        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->update(['label' => $data['label']]);
        $role->permissions()->sync($data['permissions'] ?? []);

        return back()->with('ok', 'تم حفظ صلاحيات الدور.');
    }
}
