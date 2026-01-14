@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<a href="{{ route('admin.users.index') }}" class="btn btn-outline-danger mb-3"> ← Back</a>

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold fs-5">
        User Profile Details
    </div>

    <div class="card-body">

        {{-- BASIC INFO --}}
        <h5 class="fw-bold mb-3">Basic Information</h5>

        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1 text-muted">Full Name</p>
                <p class="fw-semibold">
                    {{ $user->profile->full_name ?? '—' }}
                </p>
            </div>

            <div class ="col-md-6">
                <p class="mb-1 text-muted">Student ID</p>
                <p class="fw-semibold">
                    {{ $user->student_id }}
                </p>
            </div>

            <div class="col-md-6">
                <p class="mb-1 text-muted">Email</p>
                <p class="fw-semibold">
                    {{ $user->email }}
                </p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <p class="mb-1 text-muted">IC Number</p>
                <p class="fw-semibold">
                    {{ $user->profile->ic_number ?? '—' }}
                </p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Phone</p>
                <p class="fw-semibold">
                    {{ $user->profile->phone ?? '—' }}
                </p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Registered On</p>
                <p class="fw-semibold">
                    {{ $user->created_at->format('d M Y') }}
                </p>
            </div>
        </div>

        <div class="mb-4">
            <p class="mb-1 text-muted">Address</p>
            <p class="fw-semibold">
                {{ $user->profile->address ?? '—' }}
            </p>
        </div>

        {{-- ROLES --}}
        <h5 class="fw-bold mb-3">Manage Roles</h5>

        <form method="POST" action="{{ route('admin.users.roles.update', $user->id) }}">
            @csrf

            <div class="row mb-3">
                @foreach (\App\Models\Role::all() as $role)
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input"
                            type="checkbox"
                            name="roles[]"
                            value="{{ $role->id }}"
                            id="role_{{ $role->id }}"
                            {{ $user->roles->contains($role->id) ? 'checked' : '' }}>

                        <label class="form-check-label" for="role_{{ $role->id }}">
                            {{ ucfirst($role->name) }}
                        </label>
                    </div>
                </div>
                @endforeach
            </div>

            <button class="btn btn-primary mb-3">
                Update Roles
            </button>
        </form>

        {{-- ACCOUNT STATUS --}}
        <h5 class="fw-bold mb-3">Account Status</h5>

        @php
        $status = $user->accountStatus->status ?? 'active';
        @endphp

        <div class="mb-4">
            @if ($status === 'active')
            <span class="badge bg-success fs-6">Active</span>
            @elseif ($status === 'deactivated')
            <span class="badge bg-danger fs-6">Deactivated</span>
            @elseif ($status === 'suspended')
            <span class="badge bg-warning text-dark fs-6">Suspended</span>
            @endif

            @if ($user->accountStatus?->reason)
            <p class="text-muted mt-2">
                <strong>Reason:</strong> {{ $user->accountStatus->reason }}
            </p>
            @endif
        </div>
    </div>
</div>

{{-- ACTIONS --}}
<div class="d-flex gap-2">

    @if ($status === 'active')
    <button class="btn btn-danger"
        data-bs-toggle="modal"
        data-bs-target="#deactivateModal">
        Deactivate Account
    </button>
    @else
    <button class="btn btn-success"
        data-bs-toggle="modal"
        data-bs-target="#reactivateModal">
        Reactivate Account
    </button>
    @endif

</div>

{{-- Deactivate Modal --}}
<div class="modal fade" id="deactivateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="{{ route('admin.users.deactivate', $user->id) }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Deactivate Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="text-danger fw-semibold">
                        Are you sure you want to deactivate this account?
                    </p>

                    <div class="mb-3">
                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                        <textarea name="reason"
                            class="form-control"
                            rows="3"
                            required
                            placeholder="e.g. Inactive for more than 1 year"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-danger">
                        Confirm Deactivation
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- Reactivate Modal --}}
<div class="modal fade" id="reactivateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="{{ route('admin.users.reactivate', $user->id) }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Reactivate Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="fw-semibold">
                        This will restore the user's access to the system.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success">
                        Confirm Reactivation
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection