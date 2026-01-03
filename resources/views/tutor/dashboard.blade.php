@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dbaddon.css') }}">
@endpush

@section('title', 'Tutor Dashboard')

@section('content')
<!-- ===== Welcome Section ===== -->
<div class="mb-4">
    <h2 class="mb-1">Welcome, {{ Auth::user()->profile->full_name }}!</h2>
    <p class="text-muted">Keep up the great work! Always remember this, "Nothing is impossible, unless you give up."
    </p>
</div>

<!-- ===== Quick Stats Cards ===== -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center">
                <span class="material-icons text-primary me-2">event_available</span>
                <div>
                    <div class="fw-semibold">Upcoming Session(s)</div>
                    <div class="text-muted">{{ $upcomingCount }} session(s)</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center">
                <span class="material-icons text-success me-2">school</span>
                <div>
                    <div class="fw-semibold">Subject(s) Enrolled</div>
                    <div class="text-muted">{{ $subjectCount }} subject(s)</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center">
                <span class="material-icons text-warning me-2">stars</span>
                <div>
                    <div class="fw-semibold">Completed Session(s)</div>
                    <div class="text-muted">{{ $completedCount }} session(s)</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== Upcoming Sessions Table ===== -->
<div class="card shadow-sm mb-4 p-3">
    <h6 class="fw-semibold mb-3">Upcoming Session(s)</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Subject</th>
                    <th>Tutor</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($upcomingSessions as $session)
                    <tr>
                        <td>{{ $session->start_at->format('Y-m-d') }}</td>
                        <td>{{ $session->subject->name }}</td>
                        <td>{{ $session->learner->profile->full_name ?? 'Learner' }}</td>
                        <td>{{ $session->start_at->format('h:i A') }}</td>
                        <td><span class="badge bg-primary">Scheduled</span></td>
                        <td>
                            <a href="{{ route('tutor.sessions.show', $session) }}" class="btn btn-sm btn-outline-primary">
                                Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No upcoming sessions.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    <!-- Feedback Received -->
    <div class="col-lg-12 col-md-12">
        <div class="card shadow-sm rounded-3 h-100">
            <div class="card-header bg-primary text-white fw-semibold d-flex align-items-center justify-content-between"
                data-bs-toggle="collapse" data-bs-target="#feedbackCard" role="button" aria-expanded="true">
                <div class="d-flex align-items-center">
                    <span class="material-icons me-2 align-middle">rate_review</span>
                    Feedback Received
                </div>
                <span class="material-icons expand-icon">expand_more</span>
            </div>

            <div id="feedbackCard" class="collapse show">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <span class="material-icons text-warning me-2" style="font-size: 28px;">star</span>
                        <div>
                            <h4 class="fw-bold mb-0">{{ number_format($averageRating, 1) }} / 5</h4>
                            <small class="text-muted">Average rating from learners</small>
                        </div>
                    </div>

                            <ul class="list-group small">
                                @forelse ($feedbacks as $fb)
                                <li class="list-group-item">
                                    <strong>{{ $fb->fromUser->profile->full_name ?? 'Learner' }}:</strong> {{ $fb->comment }}
                                    <span class="text-warning">
                                        @for ($i = 0; $i < $fb->rating; $i++)
                                            &#9733;
                                        @endfor
                                    </span>
                                </li>
                                @empty
                                <li class="list-group-item text-center text-muted">No feedback received yet.</li>
                                @endforelse
                            </ul>
                </div>
            </div>
        </div>
    </div>

@endsection