@extends('layouts.app')

@section('title', 'Session Details')

@section('content')
<div class="container">

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h4 class="fw-bold text-primary">
                {{ $session->subject->name }}
            </h4>

            <p class="mb-1">
                <strong>Tutor:</strong>
                {{ $session->tutor->profile->full_name ?? 'Tutor' }}
            </p>

            <p class="mb-1">
                <strong>Phone Number:</strong>
                {{ $session->tutor->profile->phone ?? 'N/A' }}
            </p>

            <p class="mb-1">
                <strong>Email:</strong>
                {{ $session->tutor->email }}
            </p>

            <p class="mb-1">
                <strong>Date & Time:</strong>
                {{ $session->start_at->format('d M Y, h:i A') }}
                - {{ $session->end_at->format('h:i A') }}
            </p>

            <p class="mb-1">
                <strong>Status:</strong>
                <span class="badge bg-secondary">
                    {{ ucfirst($session->status) }}
                </span>
            </p>

        </div>
    </div>

    {{-- Info message --}}
    @if ($session->status === 'confirmed')
    <div class="alert alert-primary">
        <p>This session has been <b>confirmed</b>. Please contact your tutor for more details and kindly attend the session at the scheduled time. 
        Should you need to cancel, please do so at least 48 hours in advance by directly contacting your tutor.</p>
    </div>
    @endif

    @if ($session->status === 'completed')
    <div class="alert alert-success">
        This session has been completed.
    </div>
    @endif

</div>
@endsection