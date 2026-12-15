@extends('layouts.panel')

@section('title', 'Permissions')

@section('content')
<section class="heading"><div><p class="eyebrow">Access control</p><h1>Permissions</h1><p>Define access keys used by roles across ERP modules.</p></div>@if (auth()->user()->hasPermissionTo('permissions.manage'))<a class="button" href="{{ route('permissions.create') }}">＋ Add permission</a>@endif</section>
<section class="card"><div class="table-wrap"><table><thead><tr><th>Permission</th><th>Access key</th><th>Description</th><th>Roles</th><th>Actions</th></tr></thead><tbody>
    @forelse ($permissions as $permission)<tr><td>{{ $permission->name }}</td><td><code>{{ $permission->slug }}</code></td><td>{{ $permission->description ?: '—' }}</td><td>{{ $permission->roles_count }}</td><td>@if (auth()->user()->hasPermissionTo('permissions.manage'))<div class="actions"><a href="{{ route('permissions.edit', $permission) }}">Edit</a>@if ($permission->roles_count === 0)<form method="post" action="{{ route('permissions.destroy', $permission) }}" onsubmit="return confirm('Delete this permission?')">@csrf @method('DELETE')<button class="danger" type="submit">Delete</button></form>@endif</div>@endif</td></tr>
    @empty<tr><td class="empty" colspan="5">No permissions have been created.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
