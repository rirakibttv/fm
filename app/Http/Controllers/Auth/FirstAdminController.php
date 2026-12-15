<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FirstAdminController extends Controller
{
    /** @var array<string, string> */
    private const DEFAULT_PERMISSIONS = [
        'dashboard.view' => 'View dashboard',
        'users.view' => 'View users',
        'users.manage' => 'Manage users',
        'roles.view' => 'View roles',
        'roles.manage' => 'Manage roles',
        'permissions.view' => 'View permissions',
        'permissions.manage' => 'Manage permissions',
        'products.view' => 'View products',
        'products.manage' => 'Manage products',
        'customers.view' => 'View customers',
        'customers.manage' => 'Manage customers',
        'banks.view' => 'View banks',
        'banks.manage' => 'Manage banks',
        'general-information.view' => 'View general information',
        'general-information.manage' => 'Manage general information',
        'employees.view' => 'View employees',
        'employees.manage' => 'Manage employees',
        'employee-departments.view' => 'View employee departments',
        'employee-departments.manage' => 'Manage employee departments',
        'drivers.view' => 'View drivers',
        'drivers.manage' => 'Manage drivers',
        'transactions.view' => 'View transactions',
        'transactions.manage' => 'Manage transactions',
        'settings.manage' => 'Manage site settings',
    ];

    public function create(): View
    {
        abort_unless(User::query()->doesntExist(), 404);

        return view('auth.setup');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(User::query()->doesntExist(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data): User {
            $permissions = collect(self::DEFAULT_PERMISSIONS)->map(fn (string $name, string $slug): Permission =>
                Permission::query()->firstOrCreate(['slug' => $slug], ['name' => $name])
            );
            $adminRole = Role::query()->firstOrCreate(
                ['slug' => 'admin'],
                ['name' => 'Administrator', 'description' => 'Full access to the ERP.']
            );
            $adminRole->permissions()->sync($permissions->pluck('id'));

            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'is_active' => true,
            ]);
            $user->roles()->sync([$adminRole->id]);

            return $user;
        });

        auth()->login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Administrator account created.');
    }
}
