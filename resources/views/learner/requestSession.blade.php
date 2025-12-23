@extends('layouts.app')

@section('title', 'Request Tutor Session')

@section('content')
<a href="{{ route('learner.findTutor') }}" class="btn btn-outline-danger mb-3"> ← Back</a>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold fs-5">
        Tutor Details
    </div>

    <div class="card-body">

        {{-- Applicant Info --}}
        <h5 class="fw-bold mb-3">Personal Information</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <p class="mb-1 text-muted">Full Name</p>
                <p class="fw-semibold">{{ $app->full_name }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Email</p>
                <p class="fw-semibold">{{ $app->email }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Phone Number</p>
                <p class="fw-semibold">{{ $app->phone_number }}</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <p class="mb-1 text-muted">IC Number</p>
                <p class="fw-semibold">{{ $app->ic_number }}</p>
            </div>
        </div>


        {{-- Education --}}
        <h5 class="fw-bold mb-3">Education Background</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <p class="mb-1 text-muted">Course</p>
                <p class="fw-semibold">{{ $app->course }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Study Duration</p>
                <p class="fw-semibold">{{ $app->starting_year }} → {{ $app->ending_year }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Current GPA</p>
                <p class="fw-semibold">{{ number_format($app->current_gpa, 2) }}</p>
            </div>
        </div>

        <div class="mb-4">
            <p class="mb-1 text-muted">Subjects Requested to Teach</p>
            @foreach ($app->subjects as $subject)
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 me-1">
                {{ trim($subject) }}
            </span>
            @endforeach
        </div>


        {{-- Experience --}}
        <h5 class="fw-bold mb-3">Tutoring Experience</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <p class="mb-1 text-muted">Tutored Before?</p>
                <p class="fw-semibold">{{ $app->tutor_before }}</p>
            </div>

            @if ($app->tutor_before === 'Yes')
            <div class="col-md-4">
                <p class="mb-1 text-muted">Subjects Taught</p>
                <p class="fw-semibold">
                    {{ $app->subjects_taught ?? '-' }}
                </p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Teaching Duration</p>
                <p class="fw-semibold">
                    {{ $app->teaching_duration ?? '-' }}
                </p>
            </div>
            @endif
        </div>

        @if ($app->tutor_before === 'Yes')
        <div class="mb-4">
            <p class="mb-1 text-muted">Teaching Type</p>
            <p class="fw-semibold">{{ $app->teaching_type ?? '-' }}</p>
        </div>
        @endif


        {{-- Availability --}}
        <h5 class="fw-bold mb-3">Availability</h5>

        <div class="mb-4">
            @if (!empty($app->availability))
            <ul class="mb-3">
                @foreach ($app->availability as $day)
                <li>{{ $day }}</li>
                @endforeach
            </ul>
            @else
            <p class="text-muted">No availability submitted</p>
            @endif

        </div>



        {{-- Motivation & Soft Skills --}}
        <h5 class="fw-bold mb-3">Motivation & Skills</h5>
            <div class="row mb-4">
                <div class="col-md-4">
                    <p class="mb-1 text-muted">Motivation</p>
                    <p class="fw-semibold">{{ $app->motivation }}</p>
                </div>

                <div class="col-md-4">
                    <p class="mb-1 text-muted">Communication Skills</p>
                    <p class="fw-semibold">{{ $app->communication_skills }}</p>
                </div>

                <div class="col-md-4">
                    <p class="mb-1 text-muted">Confidence Level</p>
                    <p class="fw-semibold">{{ $app->confidence_level }}</p>
                </div>
            </div>
    </div>

    <div class="card-header bg-white fw-bold fs-5">
        Request Session Form
    </div>

    <div class="card-body">

        {{-- Subject Selection --}}
        <h5 class="fw-bold mb-3">Subject</h5>
        <form method="POST" action="{{ route('learner.session.store') }}">
    @csrf

    <input type="hidden" name="tutor_id" value="{{ $app->user_id }}">
    <input type="hidden" name="tutor_full_name" value="{{ $app->full_name }}">
    <div class="row mb-3">
        <div class="col-md-6">
            <p class="mb-1 text-muted">Select Subject to Request Session For</p>
            <select name="subject" class="form-select" required>
                @foreach ($app->subjects as $subject)
                <option value="{{ trim($subject) }}">{{ trim($subject) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <p class="mb-1 text-muted">Date</p>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="col-md-2">
            <p class="mb-1 text-muted">Starting Time</p>
            <input type="time" name="starting_time" class="form-control" required>
        </div>

        <div class="col-md-2">
            <p class="mb-1 text-muted">Ending Time</p>
            <input type="time" name="ending_time" class="form-control" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary px-4">
        Request Session
    </button>
</form>


@endsection