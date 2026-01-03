@extends('layouts.app')

@section('title', $subject->name . ' Sessions')

@section('content')
<div class="container">
    <h3 class="fw-bold text-primary mb-4">{{ $subject->name }} - My Sessions</h3>

    @if($sessions->isEmpty())
        <div class="alert alert-info">
            You do not have any sessions for this subject yet.
        </div>
    @else
        <div class="list-group">
            @foreach($sessions as $session)
            <a href="{{ route('tutor.sessions.show', $session) }}"
               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold">Learner: {{ $session->learner->profile->full_name ?? 'Learner' }}</div>
                    <small class="text-muted">{{ $session->start_at->format('d M Y, h:i A') }} - {{ $session->end_at->format('h:i A') }}</small>
                </div>
                <span class="badge bg-{{ match($session->status) {
                    'confirmed' => 'primary',
                    'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'secondary',
                } }}">{{ ucfirst($session->status) }}</span>
            </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
