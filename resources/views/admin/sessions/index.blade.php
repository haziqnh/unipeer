@extends('layouts.app')

@section('title', 'All Tutoring Sessions')

@section('content')
@include('message')
<div class="container">

    <h4 class="fw-bold mb-3">Tutoring Sessions</h4>

    {{-- Filters --}}
    <form method="GET" class="row g-2 mb-3">

        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="confirmed">Confirmed</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="subject_id" class="form-select">
                <option value="">All Subjects</option>
                @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="tutor_id" class="form-select">
                <option value="">All Tutors</option>
                @foreach ($tutors as $tutor)
                <option value="{{ $tutor->id }}">
                    {{ $tutor->profile->full_name ?? $tutor->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="learner_id" class="form-select">
                <option value="">All Learners</option>
                @foreach ($learners as $learner)
                <option value="{{ $learner->id }}">
                    {{ $learner->profile->full_name ?? $learner->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <input type="date" name="from" class="form-control" placeholder="From">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>

    </form>

    {{-- Table --}}
    <div class="card shadow-sm">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Date & Time</th>
                    <th>Subject</th>
                    <th>Tutor</th>
                    <th>Learner</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sessions as $session)
                <tr>
                    <td>{{ $session->id }}</td>

                    <td>
                        {{ $session->start_at->format('d M Y, g:i A') }}
                    </td>

                    <td>{{ $session->subject->name }}</td>

                    <td>{{ $session->tutor->profile->full_name ?? 'Tutor' }}</td>

                    <td>{{ $session->learner->profile->full_name ?? 'Learner' }}</td>

                    <td>
                        @php
                        $statusColors = [
                        'confirmed' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$session->status] ?? 'secondary' }}">
                            {{ ucfirst($session->status) }}
                        </span>
                    </td>

                    <td class="text-end">
                        <a href="{{ route('admin.sessions.show', $session) }}"
                            class="btn btn-sm btn-outline-secondary">
                            View
                        </a>

                        @if ($session->status !== 'cancelled')
                        <form method="POST"
                            action="{{ route('admin.sessions.cancel', $session) }}"
                            class="d-inline"
                            onsubmit="return confirm('Cancel this session?')">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">
                                Cancel
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted p-4">
                        No sessions found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-3">
            {{ $sessions->links() }}
        </div>
    </div>

</div>
@endsection