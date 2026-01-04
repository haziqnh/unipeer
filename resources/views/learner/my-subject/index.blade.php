@extends('layouts.app')

@section('title', 'My Subjects')

@section('content')
<div class="container">
    <h3 class="fw-bold mb-4 text-primary">My Subjects</h3>

    @if($subjects->isEmpty())
        <div class="alert alert-info">
            You are not enrolled in any subjects yet.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="list-group list-group-flush">
            @foreach($subjects as $subject)
                <a href="{{ route('learner.my-subject.show', $subject) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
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
