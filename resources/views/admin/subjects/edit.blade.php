@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">

    <h3 class="fw-bold text-primary mb-3">Edit Subject</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Subject Code</label>
                    <input type="text" name="code"
                           value="{{ $subject->code }}"
                           class="form-control @error('code') is-invalid @enderror"
                           required>

                    @error('code')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject Name</label>
                    <input type="text" name="name"
                           value="{{ $subject->name }}"
                           class="form-control @error('name') is-invalid @enderror"
                           required>

                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Update Subject
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
