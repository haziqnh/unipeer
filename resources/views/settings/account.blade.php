@extends('layouts.app')

@section('title', 'Account Settings')

@section('sidebar')
@include('settings.partials.sidebar')
@endsection

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session('warning'))
<div class="alert alert-warning d-flex align-items-center">
    <i class="material-icons me-2">warning</i>
    {{ session('warning') }}
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">

        <h5 class="mb-4">My Profile</h5>

        <form method="POST" action="{{ route('settings.account.update') }}">
            @csrf
            @method('PUT')

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control">
            </div>

            <!-- Full Name -->
            <div class="mb-3">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="full_name" maxlength="50" value="{{ old('full_name', $profile->full_name) }}" class="form-control">
            </div>

            <!-- IC Number -->
            <div class="mb-3">
                <label class="form-label">IC Number <span class="text-danger">*</span></label>
                <input type="text" name="ic_number" maxlength="12" value="{{ old('ic_number', $profile->ic_number) }}" class="form-control">
            </div>

            <!-- Phone -->
            <div class="mb-3">
                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                <input type="text" name="phone" maxlength="11" value="{{ old('phone', $profile->phone) }}" class="form-control">
            </div>

            <!-- Address -->
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" maxlength="100">{{ old('address', $profile->address) }}</textarea>
            </div>

            <button class="btn btn-primary">Save Changes</button>
        </form>

    </div>
</div>

@php $google = $user->googleAccount; @endphp

<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        <h5 class="mb-3">Connected Accounts</h5>

        <div class="d-flex align-items-center justify-content-between">
            <div>
                <strong>Google Calendar</strong>
                @if($google)
                <div class="text-muted small">
                    Connected as {{ $google->provider_email }}
                    <span class="badge bg-success ms-1">Syncing sessions</span>
                </div>
                @else
                <div class="text-muted small">
                    Save your tutoring sessions to your Google Calendar automatically.
                </div>
                @endif
            </div>

            @if($google)
            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#disconnectGoogleModal">
                Disconnect
            </button>
            @else
            <a href="{{ route('settings.google.connect') }}" class="btn btn-primary btn-sm">
                Connect Google
            </a>
            @endif
        </div>
    </div>
</div>

@if($google)
<div class="modal fade" id="disconnectGoogleModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('settings.google.disconnect') }}" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Disconnect Google</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>New sessions will no longer be added to your calendar. Existing events stay in Google Calendar.</p>
                <label class="form-label">Confirm your password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Disconnect</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection