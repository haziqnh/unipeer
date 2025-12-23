@extends('layouts.app')

@section('title', 'My Requests')

@section('content')
<div class="accordion pb-5 py-2" id="requestsAccordion">

    {{-- PENDING REQUESTS --}}
    <div class="accordion-item mb-3 border-0 shadow-sm">
        <h2 class="accordion-header" id="pendingHeading">
            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#pendingCollapse" aria-expanded="true">
                Pending Requests ({{ $pending->count() }})
            </button>
        </h2>

        <div id="pendingCollapse" class="accordion-collapse collapse show" data-bs-parent="#requestsAccordion">
            <div class="accordion-body">

                @if($pending->isEmpty())
                    <p class="text-muted text-center">No pending requests found.</p>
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
                            @foreach ($pending as $req)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $req->learnerProfile->full_name ?? 'N/A' }}</td>
                                    <td>{{ $req->subject }}</td>
                                    <td>{{ $req->getFormattedDateAttribute() }}</td>
                                    <td>{{ $req->getTimeRangeAttribute() }}</td>
                                    <td>
                                        <form action="{{ url('/tutor/my-requests/' . $req->id . '/approve') }}" method="POST">
                                            @csrf
                                            <select name="location" required class="form-select form-select-sm">
                                                <option value="">Select location</option>
                                                @foreach($locations as $loc)
                                                    <option value="{{ $loc }}">{{ $loc }}</option>
                                                @endforeach
                                            </select>
                                    </td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td class="text-end">
                                            <button type="submit" class="btn btn-success btn-sm mb-1">Approve</button>
                                        </form>
                                        <form action="{{ url('/tutor/my-requests/' . $req->id . '/reject') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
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

    {{-- APPROVED REQUESTS --}}
    <div class="accordion-item mb-3 border-0 shadow-sm">
        <h2 class="accordion-header" id="approvedHeading">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#approvedCollapse">
                Approved Requests ({{ $approved->count() }})
            </button>
        </h2>
        <div id="approvedCollapse" class="accordion-collapse collapse" data-bs-parent="#requestsAccordion">
            <div class="accordion-body">
                @if($approved->isEmpty())
                    <p class="text-muted text-center">No approved requests found.</p>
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
                            @foreach ($approved as $req)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $req->learnerProfile->full_name ?? 'N/A' }}</td>
                                    <td>{{ $req->subject }}</td>
                                    <td>{{ $req->getFormattedDateAttribute() }}</td>
                                    <td>{{ $req->getTimeRangeAttribute() }}</td>
                                    <td>{{ $req->location ?? '-' }}</td>
                                    <td><span class="badge bg-success">Approved</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    {{-- REJECTED REQUESTS --}}
    <div class="accordion-item mb-3 border-0 shadow-sm">
        <h2 class="accordion-header" id="rejectedHeading">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#rejectedCollapse">
                Rejected Requests ({{ $rejected->count() }})
            </button>
        </h2>
        <div id="rejectedCollapse" class="accordion-collapse collapse" data-bs-parent="#requestsAccordion">
            <div class="accordion-body">
                @if($rejected->isEmpty())
                    <p class="text-muted text-center">No rejected requests found.</p>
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
                            @foreach ($rejected as $req)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $req->learnerProfile->full_name ?? 'N/A' }}</td>
                                    <td>{{ $req->subject }}</td>
                                    <td>{{ $req->getFormattedDateAttribute() }}</td>
                                    <td>{{ $req->getTimeRangeAttribute() }}</td>
                                    <td>{{ $req->location ?? '-' }}</td>
                                    <td><span class="badge bg-danger">Rejected</span></td>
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
