@extends('layouts.admin')

@section('title', 'Subject Management')

@section('content')
<div class="container-fluid mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary">Subjects</h3>
        <a href="{{ route('subjects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Subject
        </a>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Subjects Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th style="width: 120px;">Code</th>
                        <th>Subject Name</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subjects as $subject)
                    <tr>
                        <td>{{ $subject->id }}</td>
                        <td class="fw-bold">{{ $subject->code }}</td>
                        <td>{{ $subject->name }}</td>
                        <td>
                            <a href="{{ route('subjects.edit', $subject->id) }}"
                               class="btn btn-sm btn-warning">
                               <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <form action="{{ route('subjects.destroy', $subject->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this subject?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">
                            No subjects found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
