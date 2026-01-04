@extends('layouts.app')

@section('title', 'Request Tutoring')

@section('content')
{{-- FLASH MESSAGES --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close"
        data-bs-dismiss="alert"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close"
        data-bs-dismiss="alert"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close"
        data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container">

    {{-- REQUEST FORM --}}
    <div class="card shadow-sm border-0 mb-4">

        <form id="tutoring-request-form" action="{{ route('learner.tutoring-requests.store') }}" method="POST">
            @csrf

            <div class="card-body">
                <h3 class="fw-bold text-primary mb-3">
                    Tutoring Request
                </h3>

                {{-- Subject --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subject</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">-- Select Subject --</option>
                        @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}"
                            {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Preferred Tutor --}}
                @if ($preferredTutor)
                <div class="mb-3">
                    <label class="form-label fw-semibold">Preferred Tutor</label>
                    <input type="text" class="form-control" value="{{ $preferredTutor->profile->full_name }}" disabled>
                    <input type="hidden" name="preferred_tutor_id" value="{{ $preferredTutor->id }}">
                </div>
                @endif

                {{-- Notes --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Notes (Optional)</label>
                    <textarea name="notes" rows="3" class="form-control"
                        placeholder="What do you need help with?">{{ old('notes') }}</textarea>
                </div>

                {{-- Time Slots --}}
                <label class="form-label fw-semibold">Proposed Time Slots</label>

                <div id="slots-wrapper">
                    <div class="row g-2 mb-2 slot-row">
                        <div class="col-md-5">
                            <input type="datetime-local"
                                name="slots[0][start_at]"
                                class="form-control" value="{{ old('slots.0.start_at') }}" required>
                        </div>

                        <div class="col-md-5">
                            <input type="datetime-local"
                                name="slots[0][end_at]"
                                class="form-control" value="{{ old('slots.0.end_at') }}" required>
                        </div>

                        <div class="col-md-2"></div>
                    </div>
                </div>

                <button type="button" id="add-slot"
                    class="btn btn-sm btn-outline-primary">
                    + Add Time Slot
                </button>
            </div>

            <div class="bg-white text-end px-3 mb-3">
                <button type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#confirmRequestModal">
                    Submit Request
                </button>
            </div>
        </form>
    </div>
    {{-- CONFIRM REQUEST MODAL --}}
    <div class="modal fade" id="confirmRequestModal" tabindex="-1"
        aria-labelledby="confirmRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="confirmRequestModalLabel">
                        Confirm Tutoring Request
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-2">
                        Are you sure you want to submit this tutoring request?
                    </p>
                    <p class="text-muted mb-0">
                        Once submitted, tutors will be matched based on availability.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="button"
                        class="btn btn-primary"
                        onclick="submitTutoringRequest()">
                        Confirm & Submit
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- REQUEST LIST --}}
    <div class="card shadow-sm border-0">
        <h4 class="fw-bold text-primary mb-3 px-3 pt-3">
            My Tutoring Request(s)
        </h4>

        <div class=" p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($requests as $req)
                    <tr>
                        <td>{{ $req->id }}</td>
                        <td>{{ $req->subject->name }}</td>

                        <td>
                            <span class="badge bg-{{ 
                                $req->status === 'open' ? 'success' :
                                ($req->status === 'matched' ? 'primary' : 'secondary')
                            }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </td>

                        <td>{{ $req->created_at->format('d M Y') }}</td>

                        <td class="text-end">
                            @if ($req->status === 'open')
                            <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#cancelRequestModal"
                                data-request-id="{{ $req->id }}">
                                Cancel
                            </button>
                            @else
                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                {{ ucfirst($req->status) }}
                            </button>
                            @endif
                            <a href="{{ route('learner.tutoring-requests.show', $req->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-4 text-muted">
                            No tutoring requests yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <!-- CANCEL CONFIRMATION MODAL -->
            <div class="modal fade" id="cancelRequestModal" tabindex="-1"
                aria-labelledby="cancelRequestModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="cancelRequestModalLabel">
                                Cancel Tutoring Request
                            </h5>
                            <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p class="mb-2">
                                Are you sure you want to cancel this tutoring request?
                            </p>
                            <p class="text-muted mb-0">
                                This action cannot be undone.
                            </p>
                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">
                                No, Keep Request
                            </button>

                            <form id="cancel-request-form" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger">
                                    Yes, Cancel Request
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white">
            {{ $requests->links() }}
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    let slotIndex = 1;

    document.getElementById('add-slot').addEventListener('click', function() {
        const wrapper = document.getElementById('slots-wrapper');

        const row = document.createElement('div');
        row.classList.add('row', 'g-2', 'slot-row', 'mb-2');

        row.innerHTML = `
        <div class="col-md-5">
            <input type="datetime-local"
                name="slots[${slotIndex}][start_at]"
                class="form-control"
                required>
        </div>

        <div class="col-md-5">
            <input type="datetime-local"
                name="slots[${slotIndex}][end_at]"
                class="form-control"
                required>
        </div>

        <div class="col-md-2 d-flex align-items-center">
            <button type="button"
                class="btn btn-outline-danger btn-sm remove-slot">
                Remove
            </button>
        </div>
    `;

        wrapper.appendChild(row);
        slotIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-slot')) {
            e.target.closest('.slot-row').remove();
        }
    });

    function submitTutoringRequest() {
        document.getElementById('tutoring-request-form').submit();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('cancelRequestModal');

        modal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const requestId = button.getAttribute('data-request-id');

            const form = document.getElementById('cancel-request-form');
            form.action = `/learner/tutoring-requests/${requestId}/cancel`;
        });
    });
</script>
@endpush