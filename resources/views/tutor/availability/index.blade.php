@extends('layouts.app')

@section('title', 'Weekly Availability')

@section('content')

{{-- MESSAGES --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- ADD AVAILABILITY --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold">
        Add Availability Slot
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('tutor.availability.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Day</label>
                    <select name="day_of_week" class="form-select" required>
                        <option value="">Select day</option>
                        @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $i => $day)
                        <option value="{{ $i }}">{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        Add Slot
                    </button>
                </div>
            </div>

            @error('time')
            <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </form>
    </div>
</div>

{{-- EXISTING AVAILABILITY --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">
        Your Weekly Availability
    </div>

    <div class="card-body">
        @php
        $days = [
        0 => 'Monday',
        1 => 'Tuesday',
        2 => 'Wednesday',
        3 => 'Thursday',
        4 => 'Friday',
        5 => 'Saturday',
        6 => 'Sunday',
        ];
        @endphp

        @forelse ($days as $dayIndex => $dayName)
        <div class="mb-4">
            <h6 class="fw-bold">{{ $dayName }}</h6>

            @php
            $slots = $availabilities->where('day_of_week', $dayIndex);
            @endphp

            @if ($slots->isEmpty())
            <p class="text-muted small">No availability</p>
            @else
            <ul class="list-group">
                @foreach ($slots as $slot)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        {{ $slot->start_time->format('H:i') }}
                        –
                        {{ $slot->end_time->format('H:i') }}

                        @if (!$slot->is_active)
                        <span class="badge bg-secondary ms-2">Inactive</span>
                        @endif
                    </span>

                    <div class="btn-group btn-group-sm">
                        {{-- TOGGLE --}}
                        <form method="POST" action="{{ route('tutor.availability.toggle', $slot) }}">
                            @csrf
                            <button class="btn btn-outline-secondary">
                                {{ $slot->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>

                        {{-- DELETE --}}
                        <form method="POST"
                            action="{{ route('tutor.availability.destroy', $slot) }}"
                            onsubmit="return confirm('Delete this availability slot?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger">
                                Delete
                            </button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
        @empty
        <p class="text-muted">No availability added yet.</p>
        @endforelse
    </div>
</div>

@endsection