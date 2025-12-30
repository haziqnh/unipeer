@extends('layouts.app')

@section('title', 'My Sessions')

@section('content')

<div class="container">

    {{-- FLASH MESSAGES --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h4 class="fw-bold text-primary mb-3">
                My Tutoring Sessions
            </h4>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Learner</th>
                            <th>Subject</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($sessions as $session)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $session->learner->profile->full_name ?? 'Learner' }}
                            </td>

                            <td>
                                {{ $session->subject->name }}
                            </td>

                            <td>
                                <div>
                                    {{ $session->start_at->format('d M Y') }}
                                </div>
                                <small class="text-muted">
                                    {{ $session->start_at->format('H:i') }} –
                                    {{ $session->end_at->format('H:i') }}
                                </small>
                            </td>

                            <td>
                                @php
                                $statusColor = match($session->status) {
                                'confirmed' => 'primary',
                                'completed' => 'success',
                                'cancelled' => 'secondary',
                                default => 'secondary',
                                };
                                @endphp

                                <span class="badge bg-{{ $statusColor }}">
                                    {{ ucfirst($session->status) }}
                                </span>

                                @if ($session->status === 'completed')
                                <div class="small text-muted">
                                    Attendance: {{ ucfirst($session->attendance_status) }}
                                </div>
                                @endif
                            </td>

                            <td class="text-end">

                                {{-- View --}}
                                <a href="{{ route('tutor.sessions.show', $session) }}"
                                    class="btn btn-sm btn-outline-secondary">
                                    View
                                </a>

                                {{-- CONFIRMED: before end time → Cancel --}}
                                @if ($session->status === 'confirmed' && now()->lessThan($session->end_at))
                                <form method="POST"
                                    action="{{ route('tutor.sessions.cancel', $session) }}"
                                    class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Cancel this session?')">
                                        Cancel
                                    </button>
                                </form>
                                @endif

                                {{-- Check if session status is confirmed --}}
                                {{-- and current time is after or equal to end time --}}
                                @if ($session->status === 'confirmed' && now()->greaterThanOrEqualTo($session->end_at))
                                <a href="{{ route('tutor.sessions.complete-form', $session) }}"
                                    class="btn btn-sm btn-primary">
                                    Complete
                                </a>
                                @endif

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted p-4">
                                No tutoring sessions found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection