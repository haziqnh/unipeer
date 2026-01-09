@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Tutor Header --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3">

            <div>
                <h4 class="fw-bold mb-1">
                    {{ $tutor->profile->full_name ?? 'Tutor' }}
                </h4>
                {{-- Perhaps can add more info such as bio later in future implementation --}}
                {{--
                <p class="text-muted mb-2">
                    {{ $tutor->profile->bio ?? 'No bio provided.' }}
                </p> --}}

                {{-- Tutor Information --}}
                <div class="mb-2">
                    <p class="mb-1">
                        <strong>Email:</strong>
                        {{ $tutor->email }}
                    </p>
                </div>

                {{-- Subjects --}}
                <div>
                    @foreach ($tutor->tutorSubjects as $subject)
                        <span class="badge bg-primary-subtle text-primary rounded-pill">
                            {{ $subject->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Availability Preview --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">
            Availability (Preview)
        </div>

        <div class="card-body">

            @forelse ($tutor->availabilities->where('is_active', true)->groupBy('day_of_week') as $day => $slots)
                <div class="mb-3">
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::create()->startOfWeek()->addDays($day)->format('l') }}
                    </div>

                    @foreach ($slots as $slot)
                        <span class="badge bg-light text-dark border me-1">
                            {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                        </span>
                    @endforeach
                </div>
            @empty
                <p class="text-muted mb-0">
                    Tutor has not set availability yet.
                </p>
            @endforelse

        </div>
    </div>

    {{-- Action --}}
    @if (Auth::id() !== $tutor->id)
    <div class="text-end">
        <a href="{{ route('learner.tutoring-requests.index', ['tutor_id' => $tutor->id]) }}"
           class="btn btn-primary">
            Request Tutoring Session
        </a>
    </div>
    @endif
</div>
@endsection