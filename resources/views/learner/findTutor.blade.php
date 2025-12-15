@extends('layouts.app')

@section('title', 'Find a Tutor')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">Find a Tutor</h2>
    <p class="text-muted">Search for tutors, filter by subject or rating, and request a session!</p>
</div>

<!-- Combined Search / Filter -->
<div class="row mb-4 g-2">
    <div class="col-md-4">
        <input type="text" class="form-control" placeholder="Search by tutor name">
    </div>

    <div class="col-md-3">
        <select class="form-select">
            <option value="" selected>All Subjects</option>
            <option>Mathematics</option>
            <option>Physics</option>
            <option>Chemistry</option>
            <option>Biology</option>
            <option>English</option>
        </select>
    </div>

    <div class="col-md-3">
        <select class="form-select">
            <option value="" selected>Minimum Rating</option>
            <option value="1">1 star</option>
            <option value="2">2 stars</option>
            <option value="3">3 stars</option>
            <option value="4">4 stars</option>
            <option value="5">5 stars</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>
</div>

<!-- Recommended Tutors -->
<h5 class="mb-3">Recommended Tutors</h5>
<div class="row mb-5">
    @foreach ($recommendedTutors as $tutor)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm rounded-3">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $tutor['name'] }}</h5>
                    <p class="text-muted mb-2">Subject: {{ $tutor['subject'] }}</p>
                    <p class="mb-2">
                        Rating:
                        @for ($i = 1; $i <= 5; $i++)
                            @if($i <= floor($tutor['rating']))
                                <span class="material-icons text-warning" style="font-size:18px;">star</span>
                            @elseif($i - $tutor['rating'] < 1)
                                <span class="material-icons text-warning" style="font-size:18px;">star_half</span>
                            @else
                                <span class="material-icons text-warning" style="font-size:18px;">star_outline</span>
                            @endif
                        @endfor
                        ({{ $tutor['rating'] }})
                    </p>
                    <p class="text-muted mb-3">Availability: {{ $tutor['availability'] }}</p>
                    <div class="mt-auto">
                        <button class="btn btn-primary w-100">Request Session</button>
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
                    <h5 class="card-title">{{ $tutor['name'] }}</h5>
                    <p class="text-muted mb-2">Subject: {{ $tutor['subject'] }}</p>
                    <p class="mb-2">
                        Rating:
                        @for ($i = 1; $i <= 5; $i++)
                            @if($i <= floor($tutor['rating']))
                                <span class="material-icons text-warning" style="font-size:18px;">star</span>
                            @elseif($i - $tutor['rating'] < 1)
                                <span class="material-icons text-warning" style="font-size:18px;">star_half</span>
                            @else
                                <span class="material-icons text-warning" style="font-size:18px;">star_outline</span>
                            @endif
                        @endfor
                        ({{ $tutor['rating'] }})
                    </p>
                    <p class="text-muted mb-3">Availability: {{ $tutor['availability'] }}</p>
                    <div class="mt-auto">
                        <button class="btn btn-primary w-100">Request Session</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
