@extends('layouts.app')

@section('title', 'Tutoring Matches')

@section('content')
<div class="container">

    <h4 class="fw-bold mb-3">Tutoring Matches / Assignments</h4>

    {{-- Filters --}}
    <form method="GET" class="row g-2 mb-3">

        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="proposed">Proposed</option>
                <option value="accepted">Accepted</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="matched_by" class="form-select">
                <option value="">Matched By</option>
                <option value="system">System</option>
                <option value="learner">Learner</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="tutor_id" class="form-select">
                <option value="">All Tutors</option>
                @foreach ($tutors as $tutor)
                <option value="{{ $tutor->id }}">
                    {{ $tutor->profile->full_name ?? $tutor->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="subject_id" class="form-select">
                <option value="">All Subjects</option>
                @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}">
                    {{ $subject->name }}
                </option>
                @endforeach
            </select>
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
                    <th>Match #</th>
                    <th>Request</th>
                    <th>Tutor</th>
                    <th>Learner</th>
                    <th>Subject</th>
                    <th>Matched By</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($matches as $match)
                <tr>
                    <td>{{ $match->id }}</td>

                    <td>
                        <a href="{{ route('admin.tutoring-requests.show', $match->tutoring_request_id) }}"
                            class="text-decoration-none">
                            #{{ $match->tutoring_request_id }}
                        </a>
                    </td>

                    <td>
                        {{ $match->tutor->profile->full_name ?? 'Tutor' }}
                    </td>

                    <td>
                        {{ $match->request->learner->profile->full_name ?? 'Learner' }}
                    </td>

                    <td>
                        {{ $match->request->subject->name }}
                    </td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ ucfirst($match->matched_by) }}
                        </span>
                    </td>

                    <td>
                        @php
                        $statusColors = [
                        'proposed' => 'warning',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$match->status] ?? 'secondary' }}">
                            {{ ucfirst($match->status) }}
                        </span>
                    </td>

                    <td>
                        {{ $match->created_at->format('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted p-4">
                        No match records found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-3">
            {{ $matches->links() }}
        </div>
    </div>

</div>
@endsection