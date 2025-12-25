@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
            placeholder="Search name or email"
            value="{{ request('search') }}">
    </div>

    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">All Roles</option>
            <option value="learner" @selected(request('role') == 'learner')>Learner</option>
            <option value="tutor" @selected(request('role') == 'tutor')>Tutor</option>
            <option value="admin" @selected(request('role') == 'admin')>Admin</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Registered</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>

                    <td class="fw-semibold">{{ $user->profile->full_name ?? 'Full name not available' }}</td>

                    <td>{{ $user->email }}</td>

                    <td>
                        @foreach ($user->roles as $role)
                            <span class="badge bg-primary">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </td>

                    <td>{{ $user->created_at->format('d M Y') }}</td>

                    <td class="text-end">
                        <a href="{{ route('admin.users.show', $user->id) }}"
                           class="btn btn-sm btn-outline-primary">
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted p-4">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $users->links() }}
</div>


@endsection