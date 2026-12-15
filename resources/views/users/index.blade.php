@extends('layouts.panel')

@section('title', 'Users')

@section('content')
<section class="heading"><div><p class="eyebrow">Access control</p><h1>User accounts</h1><p>Manage sign-in accounts, roles, and access status.</p></div>@if (auth()->user()->hasPermissionTo('users.manage'))<a class="button" href="{{ route('users.create') }}">＋ Add user</a>@endif</section>
<section class="card"><div class="toolbar"><form class="search" method="get" action="{{ route('users.index') }}"><input type="search" name="q" value="{{ $search }}" placeholder="Search by name or email"><button class="button" type="submit">Search</button>@if ($search)<a class="button secondary" href="{{ route('users.index') }}">Clear</a>@endif</form><span class="muted">{{ $users->total() }} users</span></div>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Roles</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @forelse ($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->roles->pluck('name')->join(', ') ?: 'No role assigned' }}</td><td><span class="status {{ $user->is_active ? '' : 'off' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td><td>@if (auth()->user()->hasPermissionTo('users.manage'))<div class="actions"><a href="{{ route('users.edit', $user) }}">Edit</a></div>@else<span class="muted">—</span>@endif</td></tr>
        @empty<tr><td class="empty" colspan="5">No users found. Add an account to grant ERP access.</td></tr>@endforelse
    </tbody></table></div>@if ($users->hasPages())<div class="pagination">{{ $users->links() }}</div>@endif
</section>
@endsection
