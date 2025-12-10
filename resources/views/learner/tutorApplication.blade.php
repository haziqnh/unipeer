@extends('layouts.learner')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/tutorapplication.css') }}">
@endpush

@section('title', 'Learner tutor_applicationform')

@section('content')
<!-- Welcome Section -->
    <h2 class="mb-1">Tutor Application Form</h2>
    <p class="text-muted">
        Keep up the great work! Always remember this, "Nothing is impossible, unless you give up."
    </p>


<!-- Content (Tutor Application Form) -->
<div class="container mt-4">
<div class="row">
    <div class="col-md-8 col-lg-12"> <!-- This fixes the oversized form -->

        <h3 class="mb-4 text-center text-box-bg">Personal Information</h3>

        <form action="{{ route('tutorApplication.submit') }}" method="POST">
            @csrf
            <!-- Personal Info -->
            <div class="mb-3">
                <label for="fullName" class="form-label">Full Name *</label>
                <input type="text" class="form-control" id="fullName" name="fullName" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address *</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address *</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>

            <div class="mb-3">
                <label for="phoneNumber" class="form-label">Phone Number *</label>
                <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" required>
            </div>

            <div class="mb-3">
                <label for="icNumber" class="form-label">IC Number *</label>
                <input type="text" class="form-control" id="icNumber" name="icNumber" required>
            </div>

            <!-- Education -->
            <h3 class="mt-5 mb-4 text-center text-box-bg">Educational Background</h3>

            <div class="mb-3">
                <label for="course" class="form-label">Course *</label>
                <input type="text" class="form-control" id="course" name="course" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="startingYear" class="form-label">Starting Year *</label>
                    <input type="date" class="form-control" id="startingYear" name="startingYear" required>
                </div>

                <div class="col-md-6">
                    <label for="endingYear" class="form-label">Ending Year *</label>
                    <input type="date" class="form-control" id="endingYear" name="endingYear" required>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label for="currentGPA" class="form-label">Current GPA *</label>
                <input type="number" step="0.01" class="form-control" id="currentGPA" name="currentGPA" required>
            </div>

            <div class="mb-3">
                <label for="studyDuration" class="form-label">Study Duration (in years) *</label>
                <input type="number" class="form-control" id="studyDuration" name="studyDuration" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Subjects to Tutor *</label>

            <div id="subjectsWrapper">
            <div class="subject-group mb-2">
                <select class="form-select" name="subjects[]" required>
                    <option value="">Select a subject</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->name }}">
                            {{ $subject->name }} ({{ $subject->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            </div>

            <button type="button" class="btn btn-secondary mt-2" id="addSubjectBtn">
            Add More Subject
            </button>
            </div>

            <!-- Tutoring Experience -->
    <h3 class="mt-5 mb-4 text-center text-box-bg">Tutoring Experience</h3>

    <div class="mb-3">
        <label class="form-label">Have you been a tutor before? *</label><br>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="tutorBefore" id="tutorYes" value="Yes" required>
            <label class="form-check-label" for="tutorYes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="tutorBefore" id="tutorNo" value="No">
            <label class="form-check-label" for="tutorNo">No</label>
        </div>
    </div>

    <div class="mb-3">
        <label for="subjectsTaught" class="form-label">Subjects Taught (if yes)</label>
        <input type="text" class="form-control" id="subjectsTaught" name="subjectsTaught">
    </div>

    <div class="mb-3">
        <label for="teachingDuration" class="form-label">Duration (e.g., 1 semester)</label>
        <input type="text" class="form-control" id="teachingDuration" name="teachingDuration">
    </div>

    <div class="mb-3">
        <label for="teachingType" class="form-label">Type of Tutoring</label>
        <select class="form-select" id="teachingType" name="teachingType">
            <option value="">Select</option>
            <option value="Peer Tutoring">Peer Tutoring</option>
            <option value="Private Tutoring">Private Tutoring</option>
            <option value="Mentoring">Mentoring</option>
            <option value="Other">Other</option>
        </select>
    </div>

    <!-- Availability -->
    <h3 class="mt-5 mb-4 text-center text-box-bg">Availability</h3>

    <div class="mb-3">
        <label class="form-label">Weekly Availability</label>
        <div class="row">
            <div class="col-md-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="mon" name="availability[]" value="Monday">
                    <label class="form-check-label" for="mon">Monday</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="tue" name="availability[]" value="Tuesday">
                    <label class="form-check-label" for="tue">Tuesday</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="wed" name="availability[]" value="Wednesday">
                    <label class="form-check-label" for="wed">Wednesday</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="thu" name="availability[]" value="Thursday">
                    <label class="form-check-label" for="thu">Thursday</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="fri" name="availability[]" value="Friday">
                    <label class="form-check-label" for="fri">Friday</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="sat" name="availability[]" value="Saturday">
                    <label class="form-check-label" for="sat">Saturday</label>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="maxLearners" class="form-label">Maximum number of learners you can handle</label>
        <select class="form-select" id="maxLearners" name="maxLearners">
            <option value="1">1 learner</option>
            <option value="2">2 learners</option>
            <option value="3">3 learners</option>
            <option value="5">5 learners</option>
        </select>
    </div>

    <!-- Motivation & Soft Skills -->
    <h3 class="mt-5 mb-4 text-center text-box-bg">Motivation & Soft Skills</h3>

    <div class="mb-3">
        <label for="motivation" class="form-label">Why do you want to become a tutor? *</label>
        <textarea class="form-control" id="motivation" name="motivation" rows="3" required></textarea>
    </div>

    <div class="mb-3">
        <label for="communicationSkills" class="form-label">How would you describe your communication skills? *</label>
        <select class="form-select" id="communicationSkills" name="communicationSkills" required>
            <option value="Excellent">Excellent</option>
            <option value="Good">Good</option>
            <option value="Fair">Fair</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="confidenceLevel" class="form-label">Rate your confidence in teaching the selected subjects (1–5) *</label>
        <input type="number" min="1" max="5" class="form-control" id="confidenceLevel" name="confidenceLevel" required>
    </div>

            <button type="submit" class="btn btn-primary w-15">Submit Application</button>
        </form>

    </div>
</div>
</div>

<script>
document.getElementById('addSubjectBtn').addEventListener('click', function () {
    const wrapper = document.getElementById('subjectsWrapper');

    // Clone the first dropdown
    const firstSelect = wrapper.querySelector('.subject-group');
    const clone = firstSelect.cloneNode(true); 

    // Clear any selected value
    clone.querySelector('select').value = "";

    // Append it
    wrapper.appendChild(clone);
});
</script>
@endsection