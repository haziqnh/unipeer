@extends('layouts.app')

@section('title', 'Session Requests')

@section('content')
<div class="container">

    <h3 class="fw-bold text-primary mb-4">
        Session Requests
    </h3>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Learner</th>
                        <th>Subject</th>
                        <th>Requested On</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($requests as $request)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $request->learner->profile->full_name ?? 'Learner' }}
                        </td>

                        <td>{{ $request->subject->name }}</td>

                        <td>{{ $request->created_at->format('d M Y') }}</td>

                        <td class="text-end">
                            <a href="{{ route('tutor.session-requests.show', $request->id) }}"
                                class="btn btn-sm btn-primary">
                                View Request
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-4 text-muted">
                            No session requests at the moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection