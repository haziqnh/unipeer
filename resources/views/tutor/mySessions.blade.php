@extends('layouts.app')

@section('title', 'My Sessions')

@section('content')
<div class="accordion pb-5 py-2" id="sessionsAccordion">

    {{-- ===========================
         UPCOMING SESSIONS
    ============================ --}}
    <div class="accordion-item mb-3 border-0 shadow-sm">
        <h2 class="accordion-header" id="upcomingHeading">
            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#upcomingCollapse" aria-expanded="true">
                Upcoming Sessions ({{ $upcomingSessions->count() }})
            </button>
        </h2>

        <div id="upcomingCollapse" class="accordion-collapse collapse show" data-bs-parent="#sessionsAccordion">
            <div class="accordion-body">

                @if($upcomingSessions->isEmpty())
                    <p class="text-muted text-center">No upcoming sessions found.</p>
                @else
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Learner</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($upcomingSessions as $session)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $session->learnerProfile->full_name ?? 'N/A' }}</td>
                                    <td>{{ $session->subject }}</td>
                                    <td>{{ $session->getFormattedDateAttribute() }}</td>
                                    <td>{{ $session->getTimeRangeAttribute() }}</td>
                                    <td>{{ $session->location ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-success">Approved</span>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ url('/tutor/my-sessions/' . $session->id . '/complete') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-success btn-sm mb-1">Completed</button>
                                        </form>
                                        <form action="{{ url('/tutor/my-sessions/' . $session->id . '/cancel') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-warning btn-sm mb-1">Cancelled</button>
                                        </form>
                                        <form action="{{ url('/tutor/my-sessions/' . $session->id . '/miss') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">Missed</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </div>

    {{-- ===========================
         PAST SESSIONS
    ============================ --}}
    <div class="accordion-item mb-3 border-0 shadow-sm">
        <h2 class="accordion-header" id="pastHeading">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#pastCollapse">
                Past Sessions ({{ $pastSessions->count() }})
            </button>
        </h2>

        <div id="pastCollapse" class="accordion-collapse collapse" data-bs-parent="#sessionsAccordion">
            <div class="accordion-body">

                @if($pastSessions->isEmpty())
                    <p class="text-muted text-center">No past sessions found.</p>
                @else
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Learner</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pastSessions as $session)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $session->learnerProfile->full_name ?? 'N/A' }}</td>
                                    <td>{{ $session->subject }}</td>
                                    <td>{{ $session->getFormattedDateAttribute() }}</td>
                                    <td>{{ $session->getTimeRangeAttribute() }}</td>
                                    <td>{{ $session->location ?? '-' }}</td>
                                    <td>
                                        @if($session->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($session->status === 'missed')
                                            <span class="badge bg-secondary">Missed</span>
                                        @elseif($session->status === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-dark text-white">{{ ucfirst($session->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </div>

</div>
@endsection
