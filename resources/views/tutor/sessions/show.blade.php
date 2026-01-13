@extends('layouts.app')

@section('title', 'Session Details')

@section('content')

<div class="container">

    {{-- FLASH MESSAGES --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h3 class="fw-bold text-primary mb-3">
                Session Details
            </h3>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Learner</strong>
                    <div>
                        {{ $session->learner->profile->full_name ?? 'Learner' }}
                    </div>
                    <div> 
                        Email: {{ $session->learner->email }}
                    </div>
                    <div> 
                        Phone: {{ $session->learner->profile->phone ?? 'N/A' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <strong>Subject</strong>
                    <div>
                        {{ $session->subject->name }}
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Date</strong>
                    <div>
                        {{ $session->start_at->format('d M Y') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <strong>Time</strong>
                    <div>
                        {{ $session->start_at->format('H:i') }} –
                        {{ $session->end_at->format('H:i') }}
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <strong>Status</strong>
                <div>
                    <span class="badge bg-{{ 
                        $session->status === 'confirmed' ? 'primary' :
                        ($session->status === 'completed' ? 'success' : 'secondary')
                    }}">
                        {{ ucfirst($session->status) }}
                    </span>
                </div>
            </div>

            @if ($session->status === 'completed')
            <div class="mb-3">
                <strong>Attendance</strong>
                <div>
                    {{ ucfirst($session->attendance_status) }}
                </div>
            </div>
            @endif

            <div class="text-end">
                <a href="{{ route('tutor.sessions.index') }}"
                    class="btn btn-outline-secondary">
                    Back
                </a>
            </div>

        </div>
    </div>

</div>

@endsection