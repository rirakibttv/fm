@extends('layouts.panel')

@section('title', $role->exists ? 'Edit role' : 'Add role')

@section('content')
<section class="heading"><div><p class="eyebrow">Access control</p><h1>{{ $role->exists ? 'Edit role' : 'Create role' }}</h1><p>Choose which ERP areas members of this role may access.</p></div></section>
<section class="card form-card"><form method="post" action="{{ $role->exists ? route('roles.update', $role) : route('roles.store') }}">@csrf @if ($role->exists) @method('PUT') @endif
    <div class="fields"><div class="field"><label for="name">Role name</label><input id="name" name="name" value="{{ old('name', $role->name) }}" required maxlength="120"></div><div class="field"><label for="slug">Access key</label><input id="slug" name="slug" value="{{ old('slug', $role->slug) }}" maxlength="120" placeholder="Generated from the name"><small>Use lowercase letters, numbers, and dashes.</small></div><div class="field full"><label for="description">Description</label><textarea id="description" name="description" rows="3" maxlength="1000">{{ old('description', $role->description) }}</textarea></div><div class="field full"><label>Permissions</label><div class="permission-grid">@forelse ($permissions as $permission)<label class="permission-check"><input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}" @checked(collect(old('permission_ids', $role->exists ? $role->permissions->pluck('id')->all() : []))->contains($permission->id))><span>{{ $permission->name }} <small>· {{ $permission->slug }}</small></span></label>@empty<span class="muted">No permissions are available yet.</span>@endforelse</div></div></div>
    <div class="form-actions"><a href="{{ route('roles.index') }}">Cancel</a><button class="button" type="submit">{{ $role->exists ? 'Save changes' : 'Create role' }}</button></div>
</form></section>
@endsection
