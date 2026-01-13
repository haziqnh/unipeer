@extends('layouts.app')

@section('title', 'Account Settings')

@section('sidebar')
@include('settings.partials.sidebar')
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">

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
@endsection