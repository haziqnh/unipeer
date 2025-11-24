@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">

    <h3 class="fw-bold text-primary mb-3">Add New Subject</h3>

    <div class="card shadow-sm border-1">
        <div class="card-body">

            <form action="{{ route('subjects.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Subject Code</label>
                    <input type="text" name="code"
                           class="form-control @error('code') is-invalid @enderror"
                           placeholder="Ex: IDP00104"
                           required>

                    @error('code')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject Name</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Ex: Introduction to Programming"
                           required>

                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Save Subject
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
