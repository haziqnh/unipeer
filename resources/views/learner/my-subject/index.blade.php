@extends('layouts.app')

@section('title', 'My Subjects')

@section('content')
<div class="container">
    <h3 class="fw-bold mb-4 text-primary">My Subjects</h3>

    {{-- Subject List --}}
    <div class="row g-4">
        @forelse ($subjects as $subject)
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">

                <div class="card-body d-flex flex-column">

                    <h5 class="fw-bold mb-1 text-center">
                        {{ $subject->name }}
                    </h5>
                </div>
                <muted class="text-center mb-3" style="margin-top: -15px; font-size: 12px">
                    {{ $sessionCount[$subject->id] ?? 0 }} session(s)
                </muted>
                <div class="mt-auto d-flex justify-content-center mb-3">
                    <a href="{{ route('learner.my-subject.show', $subject) }}"
                        class="btn btn-sm btn-outline-primary">
                        View Sessions
                    </a>
                </div>
            </div>
        </div>
        @empty
        <p>You are not enrolled in any subjects yet.</p>
        @endforelse
    </div>
</div>
@endsection