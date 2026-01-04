@extends('layouts.app')

@section('title', 'Feedback & Rating')

@section('content')
<div class="container">

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="mb-4">
                <h3 class="fw-bold text-primary">Feedback & Rating</h3>
                <p class="text-muted mb-0">
                    Share your experience to help improve tutoring quality.
                </p>
            </div>

            <p class="mb-1">
                <strong>Learner:</strong>
                {{ $session->learner->profile->full_name }}
            </p>

            <p class="text-muted mb-4">
                {{ $session->subject->name }} •
                {{ $session->start_at->format('d M Y') }}
            </p>

            <form method="POST"
                  action="{{ route('tutor.feedback-and-rating.store', $session) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Rating</label>
                    <select name="rating" class="form-select" required>
                        <option value="">-- Select Rating --</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Comment</label>
                    <textarea name="comment"
                              rows="4"
                              class="form-control"
                              required></textarea>
                </div>

                <div class="text-end">
                    <button class="btn btn-primary">
                        Submit Feedback
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
