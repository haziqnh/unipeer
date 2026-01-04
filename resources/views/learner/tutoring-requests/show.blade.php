@extends('layouts.app')

@section('title', 'Tutoring Request Details')

@section('content')
{{-- FLASH MESSAGES --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close"
        data-bs-dismiss="alert"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close"
        data-bs-dismiss="alert"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close"
        data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container">

    {{-- Request Info --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="fw-bold text-primary">
                Tutoring Request - {{ $request->subject->name }}
            </h3>

            @php
            $statusColors = [
            'open' => 'success',
            'matched' => 'primary',
            'closed' => 'secondary',
            'cancelled' => 'danger',
            ];
            @endphp

            <p class="text-muted mb-1">
                Status:
                <span class="badge bg-{{ $statusColors[$request->status] ?? 'secondary' }}">
                    {{ ucfirst($request->status) }}
                </span>
            </p>

            @if ($request->notes)
            <p class="mt-2">{{ $request->notes }}</p>
            @endif
        </div>
    </div>

    {{-- Confirmed Session --}}
    @if ($request->session)
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold text-success mb-2">
                Session Confirmed
            </h5>

            <p class="mb-1">
                <strong>Tutor:</strong>
                {{ $request->session->tutor->profile->full_name ?? 'Tutor' }}
            </p>

            <p class="mb-1">
                <strong>Date & Time:</strong>
                {{ $request->session->start_at->format('d M Y, h:i A') }}
                -
                {{ $request->session->end_at->format('h:i A') }}
            </p>

            <span class="badge bg-success">
                Confirmed
            </span>

            <p class="text-muted mt-3 mb-0">
                Your tutoring session has been confirmed.
            </p>

        </div>
    </div>
    @endif
    {{-- Accepted Match but waiting for tutor confirmation --}}
    @if (!$request->session && $acceptedMatch)
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold text-primary mb-2">
                Tutor Selected
            </h5>

            <p class="mb-1">
                <strong>Tutor:</strong>
                {{ $acceptedMatch->tutor->profile->full_name ?? 'Tutor' }}
            </p>

            <span class="badge bg-info">
                Waiting for tutor confirmation
            </span>

            <p class="text-muted mt-3 mb-0">
                Please wait while the tutor reviews your request and confirms one of your proposed time slots.
            </p>

        </div>
    </div>
    @endif

    @if (!$request->session && !$acceptedMatch)
    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            Proposed Tutors
        </div>

        <div class="card-body p-0">

            @forelse ($request->matches->where('status', 'proposed') as $match)
            <div class="border-bottom p-3 d-flex justify-content-between align-items-center">

                <div>
                    <div class="fw-semibold">
                        {{ $match->tutor->profile->full_name ?? 'Tutor' }}
                    </div>

                    <small class="text-muted">
                        Matched by system
                    </small>
                </div>

                <form method="POST"
                    action="{{ route('learner.tutoring-matches.accept', $match->id) }}">
                    @csrf
                    <button class="btn btn-sm btn-primary">
                        Choose Tutor
                    </button>
                </form>

            </div>
            @empty
            <div class="p-4 text-center text-muted">

                <p class="mb-2">
                    No tutor matches found yet.
                </p>

                @if ($request->status === 'open')
                <form method="POST"
                    action="{{ route('learner.tutoring-requests.retry-match', $request) }}">
                    @csrf

                    <button class="btn btn-sm btn-outline-primary">
                        Retry Auto Match
                    </button>
                </form>
                @endif

            </div>
            @endforelse

        </div>
    </div>
    @endif
    <div class="text-end">
                <a href="{{ route('learner.tutoring-requests.index') }}"
                    class="btn btn-outline-secondary">
                    Back
                </a>
            </div>

</div>

@endsection