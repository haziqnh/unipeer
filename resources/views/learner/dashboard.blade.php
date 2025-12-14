@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dbaddon.css') }}">
@endpush

@section('title', 'Learner Dashboard')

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
                    <div class="text-muted">3 session(s)</div>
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
                    <div class="text-muted">5 subject(s)</div>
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
                    <div class="text-muted">12 session(s)</div>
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
                <tr>
                    <td>2025-11-10</td>
                    <td>Technical Math 2</td>
                    <td>Nusral Danial</td>
                    <td>2:00 PM</td>
                    <td><span class="badge bg-primary">Scheduled</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary toggle-contact-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#contact1" aria-expanded="false" aria-controls="contact1">
                            Show
                        </button>
                    </td>
                </tr>
                <tr class="collapse bg-light" id="contact1">
                    <td colspan="6">
                        <div class="p-2">
                            <strong>Email:</strong> nusral@example.com<br>
                            <strong>Phone:</strong> +60 12-345 6789
                        </div>
                    </td>
                </tr>

                <tr>
                    <td>2025-11-12</td>
                    <td>Interface Design</td>
                    <td>Amirul Aqmal</td>
                    <td>10:00 AM</td>
                    <td><span class="badge bg-primary">Scheduled</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary toggle-contact-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#contact2" aria-expanded="false" aria-controls="contact2">
                            Show
                        </button>
                    </td>
                </tr>
                <tr class="collapse bg-light" id="contact2">
                    <td colspan="6">
                        <div class="p-2">
                            <strong>Email:</strong> amirul@example.com<br>
                            <strong>Phone:</strong> +60 13-987 6543
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Learning Goals & Feedback Row -->
<div class="row g-3 mt-2">

    <!-- Feedback Received -->
    <div class="col-lg-6 col-md-12">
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
                            <h4 class="fw-bold mb-0">4.7 / 5</h4>
                            <small class="text-muted">Average rating from tutors</small>
                        </div>
                    </div>

                    <ul class="list-group small">
                        <li class="list-group-item">
                            <strong>Sarah Lim:</strong> Great improvement on problem-solving skills! 🌟
                        </li>
                        <li class="list-group-item">
                            <strong>Amirul Aqmal:</strong> Keep practicing your UI layout exercises!
                        </li>
                        <li class="list-group-item">
                            <strong>Nusral Danial:</strong> Excellent consistency and participation.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Learning Goals -->
    <div class="col-lg-6 col-md-12">
        {{-- Check if the session contains a 'success' message --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <span class="material-icons me-2 align-middle">done</span>
        **Success!** {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
        <div class="card shadow-sm rounded-3 h-100">
            <div class="card-header bg-primary text-white fw-semibold d-flex align-items-center justify-content-between"
                data-bs-toggle="collapse" data-bs-target="#goalsCard" role="button" aria-expanded="true">
                <div class="d-flex align-items-center">
                    <span class="material-icons me-2 align-middle">flag</span>
                    Learning Goals Tracker
                </div>
                <span class="material-icons expand-icon">expand_more</span>
            </div>

            <div id="goalsCard" class="collapse show">
                <div class="card-body">
                    <p class="text-muted small mb-3">Set your personal learning goals and track your progress.</p>

                    <form action="{{ route('learning-goals.store') }}" method="POST" class="d-flex align-items-center mb-3">
                        @csrf
                        <input type="text"
                            name="goal_title" class="form-control form-control-sm me-2" placeholder="Enter a new goal..." aria-label="Goal input" required>
                        <button type="submit"
                            class="btn btn-sm btn-primary border-primary d-flex align-items-center">
                            <span class="material-icons me-1" style="font-size:16px;">add</span> Add
                        </button>
                    </form>

                    <ul class="list-group small" id="goalsList">
                        @forelse ($goals as $index => $goal)
                        <li class="list-group-item d-flex justify-content-between align-items-start {{ $index >= 3 ? 'hidden-goal' : '' }}">
                            <div>
                                {{-- Apply strikethrough class if completed --}}
                                <span class="fw-semibold {{ $goal->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
                                    {{ $goal->goal_title }}
                                </span>
                                <br>
                                {{-- Display badge based on status --}}
                                @if ($goal->is_completed)
                                <span class="badge bg-success rounded-pill mt-1">Completed</span>
                                @else
                                <span class="badge bg-warning text-dark rounded-pill mt-1">Not Completed</span>
                                @endif
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="material-icons" style="font-size:18px;">more_vert</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">

                                    {{-- MARK AS COMPLETED/NOT COMPLETED (UPDATE) --}}
                                    <form action="{{ route('learning-goals.update', $goal) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        @if ($goal->is_completed)
                                        <input type="hidden" name="is_completed" value="0">
                                        <li><button type="submit" class="dropdown-item">Mark as Not Completed</button></li>
                                        @else
                                        <input type="hidden" name="is_completed" value="1">
                                        <li><button type="submit" class="dropdown-item">Mark as Completed</button></li>
                                        @endif
                                    </form>

                                    {{-- DELETE GOAL --}}
                                    <form action="{{ route('learning-goals.destroy', $goal) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this goal?');">
                                        @csrf
                                        @method('DELETE')
                                        <li><button type="submit" class="dropdown-item text-danger">Delete</button></li>
                                    </form>
                                </ul>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted">You haven't set any learning goals yet!</li>
                        @endforelse
                    </ul>

                    {{-- Only show 'Show All' if there are more than a few goals (Optional client-side filtering) --}}
                @if (count($goals) > 3)
                <div class="text-center mt-3">
                    <button class="btn btn-sm btn-outline-primary" id="toggleGoalsList">Show All</button>
                </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection