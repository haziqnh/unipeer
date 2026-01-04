@extends('layouts.app')

@section('title', 'Tutoring Request Details')

@section('content')
@include('message')
<div class="container">

    {{-- Request Summary --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold">
                {{ $tutoringRequest->subject->name }}
            </h5>

            <p class="mb-1">
                <strong>Learner:</strong>
                {{ $tutoringRequest->learner->profile->full_name ?? 'Learner' }}
            </p>

            <p class="mb-1">
                <strong>Status:</strong>
                <span class="badge bg-primary">
                    {{ ucfirst($tutoringRequest->status) }}
                </span>
            </p>

            @if ($tutoringRequest->notes)
            <p class="mt-2">{{ $tutoringRequest->notes }}</p>
            @endif
        </div>
    </div>

    {{-- Requested Slots --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">
            Requested Time Slots
        </div>

        <ul class="list-group list-group-flush">
            @foreach ($tutoringRequest->slots as $slot)
            <li class="list-group-item">
                {{ $slot->start_at->format('d M Y g:i A') }}
                →
                {{ $slot->end_at->format('g:i A') }}
            </li>
            @endforeach
        </ul>
    </div>

    {{-- Matches --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">
            Matches
        </div>

        <ul class="list-group list-group-flush">
            @forelse ($tutoringRequest->matches as $match)
            <li class="list-group-item">
                {{ $match->tutor->profile->full_name ?? 'Tutor' }}
                <span class="badge bg-secondary ms-2">
                    {{ ucfirst($match->matched_by) }}
                </span>
                <span class="badge bg-info ms-1">
                    {{ ucfirst($match->status) }}
                </span>
            </li>
            @empty
            <li class="list-group-item text-muted">
                No matches yet.
            </li>
            @endforelse
        </ul>
    </div>

    {{-- Manual Assign --}}
    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            Manual Assign Tutor
        </div>

        <div class="card-body">
            <form method="POST"
                action="{{ route('admin.tutoring-requests.assign', $tutoringRequest) }}">
                @csrf

                <div class="mb-3">
                    <select name="tutor_id" class="form-select" required>
                        <option value="">-- Select Tutor --</option>
                        @foreach ($tutors as $tutor)
                        <option value="{{ $tutor->id }}">
                            {{ $tutor->profile->full_name ?? $tutor->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary">
                    Assign Tutor
                </button>
            </form>
        </div>
    </div>

</div>
@endsection