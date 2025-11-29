@extends('layouts.learner')

@section('title', 'Application Submitted')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h2 class="mb-4">Application Submitted Successfully!</h2>
            <p>Your tutor application has been received and is currently under review. We will contact you soon.</p>
            <a href="{{ route('learner.dashboard') }}" class="btn btn-primary mt-3">Back to Home</a>
        </div>
    </div>
</div>
@endsection