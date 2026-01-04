@extends('layouts.app')

@section('title', 'Session Details')

@section('content')
<div class="container">

    <h4 class="fw-bold mb-3">Session #{{ $session->id }}</h4>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <p><strong>Subject:</strong> {{ $session->subject->name }}</p>
            <p><strong>Date & Time:</strong> {{ $session->start_at->format('d M Y, g:i A') }}</p>

            <p><strong>Tutor:</strong>
                {{ $session->tutor->profile->full_name ?? 'Tutor' }}
            </p>

            <p><strong>Learner:</strong>
                {{ $session->learner->profile->full_name ?? 'Learner' }}
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge bg-secondary">
                    {{ ucfirst($session->status) }}
                </span>
            </p>

        </div>
    </div>

    <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary">
        Back
    </a>

</div>
@endsection