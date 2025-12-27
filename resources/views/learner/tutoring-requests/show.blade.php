@extends('layouts.app')

@section('content')

<div class="container">

    {{-- Request Info --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold text-primary">
                Tutoring Request - {{ $request->subject->name }}
            </h4>

            <p class="text-muted mb-1">
                Status: <span class="badge bg-warning">Open</span>
            </p>

            @if ($request->notes)
            <p class="mt-2">{{ $request->notes }}</p>
            @endif
        </div>
    </div>

    {{-- Proposed Tutors --}}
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
                No tutor matches found yet.
            </div>
            @endforelse

        </div>
    </div>

</div>

@endsection