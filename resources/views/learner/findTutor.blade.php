@extends('layouts.app')

@section('title', 'Find a Tutor')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">Find a Tutor</h2>
    <p class="text-muted">Search for tutors, filter by subject or rating, and request a session!</p>
</div>

<!-- Search / Filter -->
<form method="GET" action="{{ route('learner.findTutor') }}">
    <div class="row mb-4 g-2">

        <!-- Name search -->
        <div class="col-md-4">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by tutor name"
                value="{{ $searchQuery ?? '' }}"
            >
        </div>

        <!-- Subject dropdown -->
        <div class="col-md-3">
            <select name="subject" class="form-select">
                <option value="">All Subjects</option>
                @foreach ($subjects as $subject)
                    <option
                        value="{{ $subject->name }}"
                        {{ ($selectedSubject ?? '') == $subject->name ? 'selected' : '' }}
                    >
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Rating dropdown -->
        <div class="col-md-3">
            <select name="rating" class="form-select">
                <option value="">Minimum Rating</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option
                        value="{{ $i }}"
                        {{ ($selectedRating ?? '') == $i ? 'selected' : '' }}
                    >
                        {{ $i }} star{{ $i > 1 ? 's' : '' }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>

    </div>
</form>

<!-- Recommended Tutors -->
<h5 class="mb-3">Recommended Tutors</h5>
<div class="row mb-5">
    @foreach ($recommendedTutors as $tutor)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm rounded-3">
                <div class="card-body d-flex flex-column">

                    <h5 class="card-title">{{ $tutor->name }}</h5>
                    <p class="text-muted mb-2">Subject: {{ $tutor->subject }}</p>

                    <p class="mb-2">
                        Rating:
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= floor($tutor->rating))
                                <span class="material-icons text-warning" style="font-size:18px;">star</span>
                            @elseif ($i - $tutor->rating < 1)
                                <span class="material-icons text-warning" style="font-size:18px;">star_half</span>
                            @else
                                <span class="material-icons text-warning" style="font-size:18px;">star_outline</span>
                            @endif
                        @endfor
                        ({{ $tutor->rating }})
                    </p>

                    <p class="text-muted mb-3">Availability: {{ $tutor->availability }}</p>

                    <div class="mt-auto">
                        <a
                            href="{{ route('learner.requestSession', $tutor->user_id) }}"
                            class="btn btn-primary w-100"
                        >
                            Request Session
                        </a>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- All Tutors -->
<h5 class="mb-3">All Tutors</h5>
<div class="row">
    @foreach ($allTutors as $tutor)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm rounded-3">
                <div class="card-body d-flex flex-column">

                    <h5 class="card-title">{{ $tutor->name }}</h5>
                    <p class="text-muted mb-2">Subject: {{ $tutor->subject }}</p>

                    <p class="mb-2">
                        Rating:
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= floor($tutor->rating))
                                <span class="material-icons text-warning" style="font-size:18px;">star</span>
                            @elseif ($i - $tutor->rating < 1)
                                <span class="material-icons text-warning" style="font-size:18px;">star_half</span>
                            @else
                                <span class="material-icons text-warning" style="font-size:18px;">star_outline</span>
                            @endif
                        @endfor
                        ({{ $tutor->rating }})
                    </p>

                    <p class="text-muted mb-3">Availability: {{ $tutor->availability }}</p>

                    <div class="mt-auto">
                        <a
                            href="{{ route('learner.requestSession', $tutor->user_id) }}"
                            class="btn btn-primary w-100"
                        >
                            Request Session
                        </a>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
