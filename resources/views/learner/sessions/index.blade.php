@extends('layouts.app')

@section('title', 'My Tutoring Sessions')

@section('content')
<div class="container">

    <h3 class="fw-bold mb-4 text-primary">My Tutoring Sessions</h3>

    @if ($sessions->isEmpty())
    <div class="alert alert-info">
        You do not have any confirmed tutoring sessions yet.
    </div>
    @else
    <div class="card shadow-sm">
        <div class="list-group list-group-flush">

            @foreach ($sessions as $session)
            <a href="{{ route('learner.sessions.show', $session) }}"
                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">

                <div>
                    <div class="fw-semibold">
                        {{ $session->subject->name }}
                    </div>

                    <small class="text-muted">
                        Tutor:
                        {{ $session->tutor->profile->full_name ?? 'Tutor' }}
                    </small>
                </div>

                <div class="text-end">
                    <div>
                        {{ $session->start_at->format('d M Y, h:i A') }}
                    </div>

                    @php
                    $badge = match ($session->status) {
                    'confirmed' => 'primary',
                    'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'secondary',
                    };
                    @endphp

                    <span class="badge bg-{{ $badge }}">
                        {{ ucfirst($session->status) }}
                    </span>
                </div>

            </a>
            @endforeach

        </div>
    </div>
    @endif

</div>
@endsection