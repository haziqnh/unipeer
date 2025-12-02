@extends('layouts.admin')

@section('title', 'Tutor Applications')

@section('content')

<div class="accordion pb-5 py-2" id="appAccordion">

    {{-- ===========================
         PENDING APPLICATIONS
    ============================ --}}
    <div class="accordion-item mb-3 border-0 shadow-sm">
        <h2 class="accordion-header" id="pendingHeading">
            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#pendingCollapse" aria-expanded="true">
                Pending Applications ({{ $pending->total() }})
            </button>
        </h2>

        <div id="pendingCollapse" class="accordion-collapse collapse show" data-bs-parent="#appAccordion">
            <div class="accordion-body">

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold fs-5">
                        Pending Applications
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Applicant</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>GPA</th>
                                    <th>Subjects</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($pending as $app)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <div class="fw-semibold">{{ $app->full_name }}</div>
                                            <small class="text-muted">Application ID: {{ $app->id }}</small>
                                        </td>

                                        <td>{{ $app->email }}</td>
                                        <td>{{ $app->course }}</td>
                                        <td>{{ number_format($app->current_gpa, 2) }}</td>

                                        <td>
                                            @foreach (explode(',', $app->subjects) as $subject)
                                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                                                    {{ trim($subject) }}
                                                </span>
                                            @endforeach
                                        </td>

                                        <td>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        </td>

                                        <td class="text-end">
                                            <a href="{{ route('admin.tutor-applications.show', $app->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center p-4 text-muted">
                                            No pending applications found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3">
                        {{ $pending->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </div>
    </div>



    {{-- ===========================
         APPROVED APPLICATIONS
    ============================ --}}
    <div class="accordion-item mb-3 shadow-sm border-0">
        <h2 class="accordion-header" id="approvedHeading">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#approvedCollapse">
                Approved Applications ({{ $approved->total() }})
            </button>
        </h2>

        <div id="approvedCollapse" class="accordion-collapse collapse">
            <div class="accordion-body">

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold fs-5">
                        Approved Applications
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Applicant</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>GPA</th>
                                    <th>Subjects</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($approved as $app)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <div class="fw-semibold">{{ $app->full_name }}</div>
                                            <small class="text-muted">Application ID: {{ $app->id }}</small>
                                        </td>

                                        <td>{{ $app->email }}</td>
                                        <td>{{ $app->course }}</td>
                                        <td>{{ number_format($app->current_gpa, 2) }}</td>

                                        <td>
                                            @foreach (explode(',', $app->subjects) as $subject)
                                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                                                    {{ trim($subject) }}
                                                </span>
                                            @endforeach
                                        </td>

                                        <td><span class="badge bg-success">Approved</span></td>

                                        <td class="text-end">
                                            <a href="{{ route('admin.tutor-applications.show', $app->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center p-4 text-muted">
                                            No approved applications found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3">
                        {{ $approved->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </div>
    </div>



    {{-- ===========================
         REJECTED APPLICATIONS
    ============================ --}}
    <div class="accordion-item shadow-sm mb-3 border-0">
        <h2 class="accordion-header" id="rejectedHeading">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                data-bs-target="#rejectedCollapse">
                Rejected Applications ({{ $rejected->total() }})
            </button>
        </h2>

        <div id="rejectedCollapse" class="accordion-collapse collapse">
            <div class="accordion-body">

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold fs-5">
                        Rejected Applications
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Applicant</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>GPA</th>
                                    <th>Subjects</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($rejected as $app)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <div class="fw-semibold">{{ $app->full_name }}</div>
                                            <small class="text-muted">Application ID: {{ $app->id }}</small>
                                        </td>

                                        <td>{{ $app->email }}</td>
                                        <td>{{ $app->course }}</td>
                                        <td>{{ number_format($app->current_gpa, 2) }}</td>

                                        <td>
                                            @foreach (explode(',', $app->subjects) as $subject)
                                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                                                    {{ trim($subject) }}
                                                </span>
                                            @endforeach
                                        </td>

                                        <td><span class="badge bg-danger">Rejected</span></td>

                                        <td class="text-end">
                                            <a href="{{ route('admin.tutor-applications.show', $app->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center p-4 text-muted">
                                            No rejected applications found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3">
                        {{ $rejected->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection
