@extends('layouts.app')

@section('title', 'Find Tutor')

@section('content')
<div class="container">

    <h3 class="fw-bold text-primary mb-4">
        Find a Tutor
    </h3>

    {{-- Subject Filter --}}
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="subject_id" class="form-select">
                <option value="">-- All Subjects --</option>
                @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}"
                    {{ $subjectId == $subject->id ? 'selected' : '' }}>
                    {{ $subject->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">
                Filter
            </button>
        </div>
    </form>

    {{-- Tutor List --}}

    <div class="row g-4">

        @forelse ($tutors as $tutor)
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">

                <div class="card-body d-flex flex-column">

                    <h5 class="fw-bold mb-1">
                        {{ $tutor->profile->full_name ?? 'Tutor' }}
                    </h5>

                    <small class="text-muted mb-2">
                        Available for tutoring
                    </small>

                    {{-- Subjects --}}
                    <div class="mb-3">
                        @foreach ($tutor->tutorSubjects as $subject)
                        <span class="badge bg-primary-subtle text-primary rounded-pill mb-1">
                            {{ $subject->name }}
                        </span>
                        @endforeach
                    </div>

                    <div class="mt-auto d-flex justify-content-between">
                        <a href="{{ route('learner.tutors.show', $tutor->id) }}"
                            class="btn btn-sm btn-outline-primary">
                            View Profile
                        </a>
                        @if (Auth::id() !== $tutor->id)
                        <a href="{{ route('learner.tutoring-requests.index', ['tutor_id' => $tutor->id]) }}"
                            class="btn btn-sm btn-primary">
                            Request Session
                        </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">
            No tutors found.
        </div>
        @endforelse

    </div>

    <div class="mt-4">
        {{ $tutors->links() }}
    </div>

</div>
@endsection