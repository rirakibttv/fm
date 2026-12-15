<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $users = User::query()->with('roles')
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderBy('name')->paginate(25)->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User, 'roles' => Role::query()->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        unset($data['profile_photo']);
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo_path'] = $request->file('profile_photo')->store('user-profiles', 'public');
        }
        $roleIds = $data['role_ids'] ?? [];
        unset($data['role_ids']);
        $user = User::query()->create($data);
        $user->roles()->sync($roleIds);

        return redirect()->route('users.index')->with('success', 'User account created.');
    }

    public function edit(User $user): View
    {
        $user->load('roles');

        return view('users.form', ['user' => $user, 'roles' => Role::query()->orderBy('name')->get()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validatedData($request, $user);
        unset($data['profile_photo']);
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            $data['profile_photo_path'] = $request->file('profile_photo')->store('user-profiles', 'public');
        }
        $roleIds = $data['role_ids'] ?? [];
        unset($data['role_ids']);

        $willBeAdmin = Role::query()->where('slug', 'admin')->whereIn('id', $roleIds)->exists();
        $data['is_active'] = (bool) $data['is_active'];
        if ((! $data['is_active'] || ! $willBeAdmin) && $user->roles()->where('slug', 'admin')->exists()) {
            $activeAdmins = User::query()->where('is_active', true)->whereHas('roles', fn ($query) => $query->where('slug', 'admin'))->count();
            if ($activeAdmins <= 1) {
                return back()->withErrors(['role_ids' => 'At least one active administrator must remain.'])->withInput();
            }
        }

        if ($user->is(auth()->user()) && ! $data['is_active']) {
            return back()->withErrors(['is_active' => 'You cannot deactivate your own account.'])->withInput();
        }

        if (($data['password'] ?? null) === null || $data['password'] === '') {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        $user->roles()->sync($roleIds);

        return redirect()->route('users.index')->with('success', 'User account updated.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?User $user = null): array
    {
        $isCreating = $user === null;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$isCreating ? 'required' : 'nullable', 'string', 'min:10', 'confirmed'],
            'is_active' => ['required', 'boolean'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'facebook_url' => ['nullable', 'url:http,https', 'max:2048'],
            'whatsapp_url' => ['nullable', 'url:http,https', 'max:2048'],
            'role_ids' => ['nullable', 'array'],
            'role_ids.*' => ['integer', Rule::exists('roles', 'id')],
        ]);

        unset($data['password_confirmation']);

        return $data;
    }
}
