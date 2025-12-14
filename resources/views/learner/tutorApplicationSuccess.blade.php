@extends('layouts.learner')

@section('title', 'Application Submitted')

@section('content')
<div class="container justify-content-center mt-5 mb-5 min-vh-100">
    <div class="row">
        <div class="col-md-8 col-lg-12 text-center">
            <h2 class="mb-4 text-center">Application Submitted Successfully!</h2>
            <p>Your tutor application has been received and is currently under review. We will contact you soon.</p>
            <a href="{{ route('learner.dashboard') }}" class="btn btn-primary mt-3">Back to Home</a>
        </div>
    </div>
</div>
@endsection