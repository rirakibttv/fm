@extends('layouts.panel')

@section('title', 'Roles')

@section('content')
<section class="heading"><div><p class="eyebrow">Access control</p><h1>Roles</h1><p>Group permissions and assign them to user accounts.</p></div>@if (auth()->user()->hasPermissionTo('roles.manage'))<a class="button" href="{{ route('roles.create') }}">＋ Add role</a>@endif</section>
<section class="card"><div class="table-wrap"><table><thead><tr><th>Role</th><th>Access key</th><th>Description</th><th>Users</th><th>Permissions</th><th>Actions</th></tr></thead><tbody>
    @forelse ($roles as $role)<tr><td>{{ $role->name }}</td><td><code>{{ $role->slug }}</code></td><td>{{ $role->description ?: '—' }}</td><td>{{ $role->users_count }}</td><td>{{ $role->permissions_count }}</td><td>@if (auth()->user()->hasPermissionTo('roles.manage'))<div class="actions"><a href="{{ route('roles.edit', $role) }}">Edit</a>@if ($role->slug !== 'admin' && $role->users_count === 0)<form method="post" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?')">@csrf @method('DELETE')<button class="danger" type="submit">Delete</button></form>@endif</div>@endif</td></tr>
    @empty<tr><td class="empty" colspan="6">No roles have been created.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
