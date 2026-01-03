@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="fw-bold text-primary mb-3">Complete Session</h3>

    <form method="POST" action="{{ route('tutor.sessions.complete', $session) }}">
        @csrf

        <label class="form-label fw-semibold">Attendance</label>

        <select name="attendance_status" class="form-select" required>
            <option value="">-- Select --</option>
            <option value="present">Present</option>
            <option value="absent">Absent</option>
            <option value="excused">Excused</option>
        </select>

        <button class="btn btn-primary mt-3">
            Complete Session
        </button>
    </form>
</div>
@endsection