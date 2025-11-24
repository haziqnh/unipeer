@extends('layouts.admin')

@section('title', 'Subject Management')

@section('content')
<div class="container-fluid mt-4">

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- =========================
         FORM CARD (ADD / EDIT)
    ========================== -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <h4 class="fw-bold text-primary mb-3">
                @isset($subject)
                    Edit Subject
                @else
                    Add Subject
                @endisset
            </h4>

            <form action="
                @isset($subject)
                    {{ route('subjects.update', $subject->id) }}
                @else
                    {{ route('subjects.store') }}
                @endisset
            " method="POST">
                @csrf

                @isset($subject)
                    @method('PUT')
                @endisset

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="code"
                               value="{{ $subject->code ?? '' }}"
                               class="form-control @error('code') is-invalid @enderror"
                               placeholder="Ex: IDP00104" required>

                        @error('code')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="name"
                               value="{{ $subject->name ?? '' }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Ex: Introduction to Programming" required>

                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-2">
                    @isset($subject)
                        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                            Cancel Edit
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Update Subject
                        </button>
                    @else
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Add Subject
                        </button>
                    @endisset
                </div>

            </form>

        </div>
    </div>

    <!-- =========================
         SUBJECT LIST TABLE CARD
    ========================== -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <h4 class="fw-bold text-primary px-3 pt-3">Subject List</h4>

            <table class="table table-hover mb-0 mt-3">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th style="width: 140px;">Code</th>
                        <th>Subject Name</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subjects as $sub)
                    <tr>
                        <td>{{ $sub->id }}</td>
                        <td class="fw-bold">{{ $sub->code }}</td>
                        <td>{{ $sub->name }}</td>
                        <td>
                            <a href="{{ route('subjects.edit', $sub->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <form action="{{ route('subjects.destroy', $sub->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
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