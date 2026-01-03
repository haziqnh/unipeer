@extends('layouts.app')

@section('title', 'Application Submitted')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center min-vh-100 px-3">
    <div class="text-center" style="margin-top: -200px; margin-left: 200px;">
            <h2 class="fw-bold mb-4 text-primary">Application Submitted Successfully!</h2>
            <p>Your tutor application has been received and is currently under review. We will contact you soon.</p>
            <a href="{{ route('learner.dashboard') }}" class="btn btn-primary mt-3">Back to Home</a>
    </div>
</div>
@endsection