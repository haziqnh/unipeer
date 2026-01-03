@extends('layouts.app')

@section('title', 'Give Feedback')

@section('content')
<div class="container">

    <div class="mb-4">
        <h3 class="fw-bold text-primary">Feedback & Rating</h3>
        <p class="text-muted mb-0">
            Share your experience to help improve tutoring quality.
        </p>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if ($sessions->isEmpty())
        <div class="alert alert-info">
            No completed sessions available for feedback.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="list-group list-group-flush">

                @foreach ($sessions as $session)
                <div class="list-group-item d-flex justify-content-between align-items-center">

                    <div>
                        <div class="fw-semibold">
                            {{ $session->subject->name }}
                        </div>

                        <small class="text-muted">
                            Learner: {{ $session->learner->profile->full_name }}
                        </small>
                    </div>

                    <div class="text-end">
                        <div class="text-muted">
                            {{ $session->start_at->format('d M Y, h:i A') }}
                        </div>
                        @php
                            $hasReviewed = $session->feedbackAndRating
                                ->where('from_user_id', auth()->id())
                                ->isNotEmpty();
                        @endphp

                        @if ($hasReviewed)
                            <span class="badge bg-secondary">
                                Reviewed
                            </span>
                        @else
                            <a href="{{ route('tutor.feedback-and-rating.show', $session) }}"
                            class="btn btn-sm btn-outline-primary">
                                Give Feedback
                            </a>
                        @endif
                    </div>

                </div>
                @endforeach

            </div>
        </div>
    @endif

</div>
@endsection
