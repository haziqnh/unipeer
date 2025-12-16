@extends('layouts.app')

@section('title', 'Tutor Feedback')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">Feedback & Rating</h2>
    <p class="text-muted">Your satisfaction is our satisfaction. Please share your feedback so we can serve you better!</p>
</div>

<div class="container mt-5 mb-5">
    <div class="row justify-content-left">
        <div class="col-md-8">
            <div class="card shadow-sm rounded-3">
                <div class="card-header bg-primary text-white fw-semibold justify-content-between text-center">
                    <div class="d-flex align-items-center" style="font-size: 20px;">
                    <span class="material-icons me-2 align-middle">rate_review</span>Submit Feedback for Your Tutor
                    </div>
                </div>
                <div class="card-body">

                    <form action="{{ route('feedback.store') }}" method="POST">
                        @csrf

                        <!-- Tutor Selection -->
                        <div class="mb-3">
                            <label for="tutorsName" class="form-label d-flex align-items-center gap-2">
                                <span class="material-icons">person</span>
                                Select Tutor
                            </label>
                            <select class="form-select" id="tutorsName" name="tutorsName" required>
                                <option value="" disabled selected>Choose a tutor</option>
                                @foreach ($tutorsName as $tutorName)
                                    <option value="{{ $tutorName->full_name }}">
                                        {{ $tutorName->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Rating -->
                        <div class="mb-3">
                            <label class="form-label d-flex align-items-center gap-2 mb-2">
                                <span class="material-icons text-warning">star</span>
                                Rating
                            </label>
                            <div class="d-flex gap-3">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="rating"
                                               id="rating{{ $i }}"
                                               value="{{ $i }}"
                                               required>
                                        <label class="form-check-label" for="rating{{ $i }}">
                                            {{ $i }}
                                        </label>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <!-- Comments -->
                        <div class="mb-4">
                            <label for="comments" class="form-label">Comments</label>
                            <textarea class="form-control"
                                      id="comments"
                                      name="comments"
                                      rows="4"
                                      placeholder="Share your experience with this tutor..."
                                      required></textarea>
                        </div>

                        <!-- Submit -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                Submit Feedback
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection