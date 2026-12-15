@extends('layouts.panel')

@section('title', $permission->exists ? 'Edit permission' : 'Add permission')

@section('content')
<section class="heading"><div><p class="eyebrow">Access control</p><h1>{{ $permission->exists ? 'Edit permission' : 'Create permission' }}</h1><p>Permission keys are checked by the server on protected ERP pages.</p></div></section>
<section class="card form-card"><form method="post" action="{{ $permission->exists ? route('permissions.update', $permission) : route('permissions.store') }}">@csrf @if ($permission->exists) @method('PUT') @endif
    <div class="fields"><div class="field"><label for="name">Permission name</label><input id="name" name="name" value="{{ old('name', $permission->name) }}" required maxlength="120"></div><div class="field"><label for="slug">Access key</label><input id="slug" name="slug" value="{{ old('slug', $permission->slug) }}" maxlength="120" placeholder="Example: users.manage"></div><div class="field full"><label for="description">Description</label><textarea id="description" name="description" rows="3" maxlength="1000">{{ old('description', $permission->description) }}</textarea></div></div>
    <div class="form-actions"><a href="{{ route('permissions.index') }}">Cancel</a><button class="button" type="submit">{{ $permission->exists ? 'Save changes' : 'Create permission' }}</button></div>
</form></section>
@endsection
