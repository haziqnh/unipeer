@extends('layouts.app')

@section('title', 'My Subjects')

@section('content')
<div class="container">
    <h3 class="fw-bold text-primary mb-4">My Subjects</h3>

    @if($subjects->isEmpty())
        <div class="alert alert-info">
            You are not assigned to any subjects yet.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="list-group list-group-flush">
            @foreach($subjects as $subject)
                <a href="{{ route('tutor.my-subject.show', $subject) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $subject->name }}</div>
                        <small class="text-muted">Click to see sessions</small>
                    </div>
                </a>
            @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
