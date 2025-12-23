@extends('layouts.app')

@section('title', 'My Sessions')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">My Sessions</h2>
    <p class="text-muted">See all your scheduled physical tutoring sessions, upcoming and past.</p>
</div>

<!-- Upcoming Sessions -->
<h5 class="mb-3">Upcoming Sessions</h5>
<div class="row">
    @foreach($upcomingSessions as $session)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm rounded-3">
                <div class="card-header text-white fw-semibold justify-content-between text-center 
                @if($session['status'] == 'Approved') bg-primary  
                @else bg-danger @endif">
                    <div class="d-flex align-items-center" style="font-size: 20px;">
                    {{ $session['tutor'] }}
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-1">Subject: {{ $session['subject'] }}</p>
                    <p class="mb-1">Date: {{ $session['date'] }} | Time: {{ $session['time'] }}</p>
                    <p class="mb-2">Location: {{ $session['location'] }}</p>
                    <p>
                        Status:
                        @if($session['status'] === 'Approved')
                            <span class="badge bg-primary">Accepted</span>
                        @elseif($session['status'] === 'Cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Past Sessions -->
<h5 class="mb-3 mt-4">Past Sessions</h5>
<div class="row">
    @foreach($pastSessions as $session)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm rounded-3 ">
                <div class="card-header text-white fw-semibold justify-content-between text-center 
                @if($session['status'] == 'Completed') bg-primary 
                @elseif($session['status'] == 'Missed') bg-secondary 
                @else bg-danger @endif">
                    <div class="d-flex align-items-center" style="font-size: 20px;">
                    {{ $session['tutor'] }}
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-1">Subject: {{ $session['subject'] }}</p>
                    <p class="mb-1">Date: {{ $session['date'] }} | Time: {{ $session['time'] }}</p>
                    <p class="mb-2">Location: {{ $session['location'] }}</p>
                    <p>
                        Status:
                        @if($session['status'] === 'Completed')
                            <span class="badge bg-primary">Completed</span>
                        @elseif($session['status'] === 'Cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @elseif($session['status'] === 'Missed')
                            <span class="badge bg-secondary">Missed</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
