@extends('layouts.app')

@section('title', 'Tutor Applications')

@section('content')
<a href="{{ route('admin.tutor-applications.index') }}" class="btn btn-outline-danger mb-3"> ← Back</a>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold fs-5">
        Tutor Application Details
    </div>

    <div class="card-body">

        {{-- Applicant Info --}}
        <h5 class="fw-bold mb-3">Personal Information</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <p class="mb-1 text-muted">Full Name</p>
                <p class="fw-semibold">{{ $app->full_name }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Email</p>
                <p class="fw-semibold">{{ $app->email }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Phone Number</p>
                <p class="fw-semibold">{{ $app->phone_number }}</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <p class="mb-1 text-muted">IC Number</p>
                <p class="fw-semibold">{{ $app->ic_number }}</p>
            </div>

            <div class="col-md-8">
                <p class="mb-1 text-muted">Address</p>
                <p class="fw-semibold">{{ $app->address }}</p>
            </div>
        </div>


        {{-- Education --}}
        <h5 class="fw-bold mb-3">Education Background</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <p class="mb-1 text-muted">Course</p>
                <p class="fw-semibold">{{ $app->course }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Study Duration</p>
                <p class="fw-semibold">{{ $app->starting_year }} → {{ $app->ending_year }}</p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Current GPA</p>
                <p class="fw-semibold">{{ number_format($app->current_gpa, 2) }}</p>
            </div>
        </div>

        <div class="mb-4">
            <p class="mb-1 text-muted">Subjects Requested to Teach</p>
            @foreach ($app->subjects as $subject)
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 me-1">
                {{ trim($subject) }}
            </span>
            @endforeach
        </div>


        {{-- Experience --}}
        <h5 class="fw-bold mb-3">Tutoring Experience</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <p class="mb-1 text-muted">Tutored Before?</p>
                <p class="fw-semibold">{{ $app->tutor_before }}</p>
            </div>

            @if ($app->tutor_before === 'Yes')
            <div class="col-md-4">
                <p class="mb-1 text-muted">Subjects Taught</p>
                <p class="fw-semibold">
                    {{ $app->subjects_taught ?? '-' }}
                </p>
            </div>

            <div class="col-md-4">
                <p class="mb-1 text-muted">Teaching Duration</p>
                <p class="fw-semibold">
                    {{ $app->teaching_duration ?? '-' }}
                </p>
            </div>
            @endif
        </div>

        @if ($app->tutor_before === 'Yes')
        <div class="mb-4">
            <p class="mb-1 text-muted">Teaching Type</p>
            <p class="fw-semibold">{{ $app->teaching_type ?? '-' }}</p>
        </div>
        @endif


        {{-- Availability --}}
        <h5 class="fw-bold mb-3">Availability</h5>

        <div class="mb-4">
            @if (!empty($app->availability))
            <ul class="mb-3">
                @foreach ($app->availability as $day)
                <li>{{ $day }}</li>
                @endforeach
            </ul>
            @else
            <p class="text-muted">No availability submitted</p>
            @endif

            <p class="mb-1 text-muted">Maximum Learners</p>
            <p class="fw-semibold">{{ $app->max_learners }}</p>
        </div>



        {{-- Motivation & Soft Skills --}}
        <h5 class="fw-bold mb-3">Motivation & Skills</h5>

        <div class="mb-3">
            <p class="mb-1 text-muted">Motivation</p>
            <p class="fw-semibold">{{ $app->motivation }}</p>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <p class="mb-1 text-muted">Communication Skills</p>
                <p class="fw-semibold">{{ $app->communication_skills }}</p>
            </div>

            <div class="col-md-6">
                <p class="mb-1 text-muted">Confidence Level</p>
                <p class="fw-semibold">{{ $app->confidence_level }}</p>
            </div>
        </div>

        {{-- Admin Remarks (if any) --}}
        @if ($app->status === 'rejected' && !empty($app->remarks))
        <div class="mb-4">
            <h5 class="fw-bold mb-3 text-danger">Rejection Remarks</h5>
            <p class="fw-semibold">{{ $app->remarks }}</p>
        </div>
        @endif
    </div>
</div>

{{-- ACTIONS --}}
<div class="d-flex justify-content-end gap-2">
    @if ($app->status === 'pending')

    <button class="btn btn-success px-4" data-bs-toggle="modal" data-bs-target="#approveModal">
        Approve
    </button>

    <button class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#rejectModal">
        Reject
    </button>

    @elseif ($app->status === 'approved')
    <span class="badge bg-success fs-6 px-3 py-2">Approved</span>
    @else
    <span class="badge bg-danger fs-6 px-3 py-2">Rejected</span>
    @endif
</div>


<!-- APPROVE CONFIRMATION MODAL -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="approveModalLabel">Confirm Approval</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to <strong>APPROVE</strong> this tutor application?
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                <form action="{{ route('admin.tutor-applications.approve', $app->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success px-4">
                        Yes, Approve
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

<!-- REJECT CONFIRMATION MODAL -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejectModalLabel">Confirm Rejection</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.tutor-applications.reject', $app->id) }}" method="POST">
                @csrf

                <div class="modal-body">
                    <p>
                        Are you sure you want to <strong>REJECT</strong> this tutor application?
                    </p>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">
                            Rejection Remarks <span class="text-muted">(optional)</span>
                        </label>

                        <textarea
                            name="remarks"
                            class="form-control"
                            rows="3"
                            placeholder="Reason for rejection (visible to admin / applicant if you choose)">
                        </textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-danger px-4">
                        Yes, Reject
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection