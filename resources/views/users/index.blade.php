@extends('layouts.app')
@section('title', 'User Management')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>User Management</h1>
        <p>Manage user accounts and roles</p>
    </div>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered</th>
                <th>Change Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td style="font-weight:500">{{ $user->name }}</td>
                <td style="color:#6b6b67">{{ $user->email }}</td>
                <td>
                    <span class="role-badge {{ $user->role?->name }}">
                        {{ ucfirst($user->role?->name ?? '—') }}
                    </span>
                </td>
                <td style="font-size:12px; color:#9c9a92">{{ $user->created_at->format('M d, Y') }}</td>
                <td>
                    <form action="{{ route('users.updateRole', $user) }}" method="POST"
                          style="display:flex; gap:6px;">
                        @csrf @method('PATCH')
                        <select name="role_id" class="filter-select">
                            <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>Admin</option>
                            <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Attorney</option>
                            <option value="3" {{ $user->role_id == 3 ? 'selected' : '' }}>Client</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection