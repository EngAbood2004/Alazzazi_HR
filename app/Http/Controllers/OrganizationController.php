<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $organizations = Organization::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%")
                        ->orWhere('address', 'like', "%$search%");
                });
            })
            ->orderBy('name')
            ->get();

        $organizationsForMap = $organizations
            ->filter(fn (Organization $organization): bool => $organization->latitude !== null && $organization->longitude !== null)
            ->map(fn (Organization $organization): array => [
                'name' => $organization->name,
                'address' => $organization->address,
                'latitude' => $organization->latitude,
                'longitude' => $organization->longitude,
            ])
            ->values();

        return view('organizations.index', compact('organizations', 'organizationsForMap'));
    }

    public function create(): View
    {
        return view('organizations.form', ['organization' => new Organization]);
    }

    public function store(Request $request): RedirectResponse
    {
        Organization::create($this->validatedData($request));

        return redirect()->route('organizations.index')->with('ok', 'تمت إضافة المؤسسة أو الجمعية.');
    }

    public function edit(Organization $organization): View
    {
        return view('organizations.form', compact('organization'));
    }

    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $organization->update($this->validatedData($request));

        return redirect()->route('organizations.index')->with('ok', 'تم تحديث بيانات المؤسسة.');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        $organization->delete();

        return back()->with('ok', 'تم حذف المؤسسة.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(['institution', 'association', 'company', 'other'])],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
