@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary">
            Confirm Tutoring Session
        </h4>

        <a href="{{ route('tutor.session-requests.index') }}"
            class="btn btn-sm btn-outline-secondary">
            Back
        </a>
    </div>

    {{-- Request Info --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-semibold mb-2">
                {{ $request->subject->name }}
            </h5>

            <p class="mb-1">
                <strong>Learner:</strong>
                {{ $request->learner->profile->full_name ?? 'Learner' }}
            </p>

            @if ($request->notes)
            <p class="mt-2 text-muted">
                <strong>Notes:</strong><br>
                {{ $request->notes }}
            </p>
            @endif

        </div>
    </div>

    {{-- Slot Selection --}}
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">
            Proposed Time Slots
        </div>

        <div class="card-body">

            <form method="POST"
                action="{{ route('tutor.session-requests.confirm', $request->id) }}">
                @csrf

                @foreach ($request->slots as $slot)
                <div class="form-check border rounded p-3 mb-2">
                    <input class="form-check-input"
                        type="radio"
                        name="slot_id"
                        value="{{ $slot->id }}"
                        id="slot{{ $slot->id }}"
                        required>

                    <label class="form-check-label fw-semibold"
                        for="slot{{ $slot->id }}">
                        {{ $slot->start_at->format('d M Y, h:i A') }}
                        -
                        {{ $slot->end_at->format('h:i A') }}
                    </label>
                </div>
                @endforeach

                @error('slot_id')
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
                @enderror

                <div class="text-end mt-4">
                    <button class="btn btn-success">
                        Confirm Session
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection