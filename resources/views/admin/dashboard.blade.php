@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="mb-1">Welcome, {{ Auth::user()->profile->full_name ?? Auth::user()->name }}!</h2>
        <p class="text-muted mb-0">System overview and recent activity.</p>
    </div>

    {{-- KPI CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Users</div>
                    <div class="fs-4 fw-bold">{{ $stats['total_users'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Subjects</div>
                    <div class="fs-4 fw-bold">{{ $stats['total_subjects'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Pending Tutor Apps</div>
                    <div class="fs-4 fw-bold">{{ $stats['pending_tutor_applications'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Open Tutoring Requests</div>
                    <div class="fs-4 fw-bold">{{ $stats['open_requests'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECOND ROW KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Upcoming Sessions</div>
                    <div class="fs-4 fw-bold">{{ $stats['sessions_upcoming'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Sessions Today</div>
                    <div class="fs-4 fw-bold">{{ $stats['sessions_today'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Completed (This Month)</div>
                    <div class="fs-4 fw-bold">{{ $stats['sessions_completed_this_month'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Cancelled (This Month)</div>
                    <div class="fs-4 fw-bold">{{ $stats['sessions_cancelled_this_month'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mt-3">
        <div class="card-header bg-white fw-bold">
            Requests Needing Attention
            <span class="text-muted fw-normal small">(Open requests with no matches)</span>
        </div>

        <div class="card-body p-0">
            <table class="table mb-0 table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Learner</th>
                        <th>Subject</th>
                        <th class="text-end">Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requestsNeedingAttention as $req)
                    <tr>
                        <td>{{ $req->id }}</td>
                        <td>{{ $req->learner->profile->full_name ?? $req->learner->name ?? '—' }}</td>
                        <td>{{ $req->subject->code ?? '' }} {{ $req->subject->name ?? '—' }}</td>
                        <td class="text-end text-muted small">
                            {{ optional($req->created_at)->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted p-4">
                            No requests need attention right now.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-3 mt-3">
        {{-- Latest Requests --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">
                    Latest Tutoring Requests
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0 table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Learner</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th class="text-end">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestRequests as $req)
                            <tr>
                                <td>{{ $req->id }}</td>
                                <td>{{ $req->learner->profile->full_name ?? $req->learner->name ?? '—' }}</td>
                                <td>{{ $req->subject->code ?? '' }} {{ $req->subject->name ?? '—' }}</td>
                                <td>
                                    <span class="badge
                                            @if($req->status === 'open') bg-warning text-dark
                                            @elseif($req->status === 'matched') bg-primary
                                            @elseif($req->status === 'closed') bg-success
                                            @else bg-secondary
                                            @endif
                                        ">
                                        {{ ucfirst($req->status) }}
                                    </span>
                                </td>
                                <td class="text-end text-muted small">
                                    {{ optional($req->created_at)->diffForHumans() }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-4">
                                    No requests yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right column --}}
        <div class="col-lg-5">
            {{-- Upcoming Sessions --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">
                    Upcoming Sessions
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0 table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Subject</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingSessions as $s)
                            <tr>
                                <td class="small">
                                    {{ \Carbon\Carbon::parse($s->start_at)->format('d M Y, g:i A') }}
                                </td>
                                <td class="small">
                                    {{ $s->subject->code ?? '' }}
                                </td>
                                <td>
                                    <span class="badge {{ $s->status === 'confirmed' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ ucfirst($s->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted p-4">
                                    No upcoming sessions.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Top Subjects --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">
                    Top Requested Subjects
                </div>
                <div class="card-body">
                    @forelse($topSubjects as $row)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="fw-semibold">
                                {{ $row->subject->code ?? '—' }} {{ $row->subject->name ?? '' }}
                            </div>
                            <div class="text-muted small">Subject ID: {{ $row->subject_id }}</div>
                        </div>
                        <span class="badge bg-primary">{{ $row->total }}</span>
                    </div>
                    @empty
                    <div class="text-muted">No data yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection