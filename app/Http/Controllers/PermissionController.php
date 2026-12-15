<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::query()->withCount('roles')->orderBy('name')->get();

        return view('permissions.index', compact('permissions'));
    }

    public function create(): View
    {
        return view('permissions.form', ['permission' => new Permission]);
    }

    public function store(Request $request): RedirectResponse
    {
        Permission::query()->create($this->validatedData($request));

        return redirect()->route('permissions.index')->with('success', 'Permission created.');
    }

    public function edit(Permission $permission): View
    {
        return view('permissions.form', compact('permission'));
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $permission->update($this->validatedData($request, $permission));

        return redirect()->route('permissions.index')->with('success', 'Permission updated.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        if ($permission->roles()->where('slug', 'admin')->exists()) {
            return back()->withErrors(['permission' => 'A permission assigned to the Administrator role cannot be deleted.']);
        }

        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?Permission $permission = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name', ''))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash', Rule::unique('permissions', 'slug')->ignore($permission?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        return $data;
    }
}
