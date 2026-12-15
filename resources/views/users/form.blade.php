@extends('layouts.panel')

@section('title', $user->exists ? 'Edit user' : 'Add user')

@section('content')
<section class="heading"><div><p class="eyebrow">Access control</p><h1>{{ $user->exists ? 'Edit user account' : 'Create user account' }}</h1><p>Set login details, role membership, and account status.</p></div></section>
<section class="card form-card"><form method="post" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">@csrf @if ($user->exists) @method('PUT') @endif
    <div class="fields"><div class="field"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name"></div><div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email"></div>
    <div class="field"><label for="password">{{ $user->exists ? 'New password (optional)' : 'Password' }}</label><input id="password" type="password" name="password" {{ $user->exists ? '' : 'required' }} minlength="10" autocomplete="new-password"><small>{{ $user->exists ? 'Leave blank to keep the current password.' : 'Use at least 10 characters.' }}</small></div><div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} minlength="10" autocomplete="new-password"></div>
    <div class="field full"><label>Roles</label><div class="permission-grid">@forelse ($roles as $role)<label class="permission-check"><input type="checkbox" name="role_ids[]" value="{{ $role->id }}" @checked(collect(old('role_ids', $user->exists ? $user->roles->pluck('id')->all() : []))->contains($role->id))><span>{{ $role->name }}</span></label>@empty<span class="muted">Create a role before assigning one.</span>@endforelse</div></div>
    <div class="field full"><input type="hidden" name="is_active" value="0"><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))> Active account · allow sign-in</label></div></div>
    <div class="form-actions"><a href="{{ route('users.index') }}">Cancel</a><button class="button" type="submit">{{ $user->exists ? 'Save changes' : 'Create user' }}</button></div>
</form></section>
@endsection
