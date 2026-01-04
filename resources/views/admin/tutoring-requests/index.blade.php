@extends('layouts.app')

@section('title', 'Tutoring Requests')

@section('content')
<div class="container">

    <h4 class="fw-bold mb-3">Tutoring Requests</h4>

    {{-- Filters --}}
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="open">Open</option>
                <option value="matched">Matched</option>
                <option value="cancelled">Cancelled</option>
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
            <input type="date" name="from" class="form-control">
        </div>

        <div class="col-md-2">
            <input type="date" name="to" class="form-control">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    {{-- Table --}}
    <div class="card shadow-sm">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Learner</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Slots</th>
                    <th>Matches</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->learner->profile->full_name ?? 'Learner' }}</td>
                    <td>{{ $req->subject->name }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td>{{ $req->slots_count }}</td>
                    <td>{{ $req->matches_count }}</td>
                    <td>{{ $req->created_at->format('d M Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.tutoring-requests.show', $req) }}"
                            class="btn btn-sm btn-outline-primary">
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted p-4">
                        No tutoring requests found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-3">
            {{ $requests->links() }}
        </div>
    </div>

</div>
@endsection