@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/tutorapplication.css') }}">
@endpush

@section('title', 'Learner tutor_applicationform')

@section('content')
<!-- Welcome Section -->
    <h3 class="fw-bold text-primary mb-1">Tutor Application Form</h3>
    <p class="text-muted">
        Your effort today can inspire someone’s success tomorrow.
    </p>


<!-- Content (Tutor Application Form) -->
<div class="container mt-4">
<div class="row">
    <div class="col-md-8 col-lg-12">
        <div class="card shadow-sm p-3 h-100">
            <h3 class="mb-4 text-center text-box-bg">Personal Information</h3>

            <form action="{{ route('tutorApplication.submit') }}" method="POST">
            @csrf
            <!-- Personal Info -->
            <div class="mb-3">
                <label for="fullName" class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control text-secondary" id="fullName" name="fullName" readonly value="{{ old('full_name', $profile->full_name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" class="form-control text-secondary" id="email" name="email" readonly value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                @if($profile->address === null || $profile->address === '')
                <input type="text" class="form-control" id="address" name="address">
                @else   
                <input type="text" class="form-control text-secondary" id="address" name="address" value="{{ old('address', $profile->address ?? '') }}">
                @endif
            </div>

            <div class="mb-3">
                <label for="phoneNumber" class="form-label">Phone Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control text-secondary" id="phoneNumber" name="phoneNumber" readonly value="{{ old('phoneNumber', $profile->phone ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label for="icNumber" class="form-label">IC Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control text-secondary" id="icNumber" name="icNumber" readonly value="{{ old('icNumber', $profile->ic_number ?? '') }}" required>
            </div>

            <!-- Education -->
            <h3 class="mt-5 mb-4 text-center text-box-bg">Educational Background</h3>

            <div class="mb-3">
                <label for="course" class="form-label">Course </label>
                <input type="text" class="form-control text-secondary" id="course" name="course" readonly value="Foundation in Computer Technology (FICT)" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="startingYear" class="form-label">Starting Year <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="startingYear" name="startingYear" required>
                </div>

                <div class="col-md-6">
                    <label for="endingYear" class="form-label">Ending Year <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="endingYear" name="endingYear" required>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label for="currentGPA" class="form-label">Current GPA (1–4) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" max="4" class="form-control" id="currentGPA" name="currentGPA" required>
            </div>

            <div class="mb-3">
                <label for="studyDuration" class="form-label">Study Duration (Months) <span class="text-danger">*</span></label>
                <input type="number" min="1" class="form-control text-secondary" id="studyDuration" name="studyDuration" value="0" readonly required>
            </div>

            <div class="mb-3">
                <label class="form-label">Subjects to Tutor <span class="text-danger">*</span></label>

            <div id="subjectsWrapper">
            <div class="subject-group mb-2 d-flex gap-2">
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

            <button type="button" class="btn btn-primary mt-2" id="addSubjectBtn">
            Add More Subject
            </button>
            </div>

            <!-- Tutoring Experience -->
            <h3 class="mt-5 mb-4 text-center text-box-bg">Tutoring Experience</h3>

            <div class="mb-3">
                <label class="form-label">Have you been a tutor before? <span class="text-danger">*</span></label><br>
                <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="tutorBefore" id="tutorYes" value="Yes" required>
                <label class="form-check-label" for="tutorYes">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="tutorBefore" id="tutorNo" value="No">
                <label class="form-check-label" for="tutorNo">No</label>
                </div>
            </div>

            <div id="experienceFields" style="display: none;">
                <div class="mb-3">
                <label for="subjectsTaught" class="form-label">Subjects Taught (if yes) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subjectsTaught" name="subjectsTaught" required>
                </div>

                <div class="mb-3">
                <label for="teachingDuration" class="form-label">Duration (e.g., 1 semester) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="teachingDuration" name="teachingDuration" required>
                </div>

                <div class="mb-3">
                <label for="teachingType" class="form-label">Type of Tutoring <span class="text-danger">*</span></label>
                <select class="form-select" id="teachingType" name="teachingType" required>
                    <option value="">Select</option>
                    <option value="Peer Tutoring">Peer Tutoring</option>
                    <option value="Private Tutoring">Private Tutoring</option>
                    <option value="Mentoring">Mentoring</option>
                    <option value="Other">Other</option>
                </select>
                </div>
            </div>

            <!-- Availability -->
            <h3 class="mt-5 mb-4 text-center text-box-bg">Availability</h3>

            <div class="mb-3">
            <label class="form-label">Weekly Availability <span class="text-danger">*</span></label>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="mon" name="availability[]" value="Monday" >
                        <label class="form-check-label" for="mon">Monday</label>
                        </div>
                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="tue" name="availability[]" value="Tuesday" >
                        <label class="form-check-label" for="tue">Tuesday</label>
                        </div>
                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="wed" name="availability[]" value="Wednesday" >
                        <label class="form-check-label" for="wed">Wednesday</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="thu" name="availability[]" value="Thursday" >
                        <label class="form-check-label" for="thu">Thursday</label>
                        </div>
                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="fri" name="availability[]" value="Friday" >
                        <label class="form-check-label" for="fri">Friday</label>
                        </div>
                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="sat" name="availability[]" value="Saturday" >
                        <label class="form-check-label" for="sat">Saturday</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="sun" name="availability[]" value="Sunday" >
                        <label class="form-check-label" for="sun">Sunday</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
            <label for="maxLearners" class="form-label">Maximum number of learners you can handle <span class="text-danger">*</span></label>
            <select class="form-select" id="maxLearners" name="maxLearners" required>
                <option value="">Select</option>
                <option value="1">1 learner</option>
                <option value="2">2 learners</option>
                <option value="3">3 learners</option>
                <option value="4">4 learners</option>
                <option value="5">5 learners</option>
            </select>
            </div>

            <!-- Motivation & Soft Skills -->
            <h3 class="mt-5 mb-4 text-center text-box-bg">Motivation & Soft Skills</h3>

            <div class="mb-3">
            <label for="motivation" class="form-label">Why do you want to become a tutor? <span class="text-danger">*</span></label>
            <textarea class="form-control" id="motivation" name="motivation" rows="3" max="500" required></textarea>
            </div>

            <div class="mb-3">
            <label for="communicationSkills" class="form-label">How would you describe your communication skills? <span class="text-danger">*</span></label>
            <select class="form-select" id="communicationSkills" name="communicationSkills" required>
                <option value="Excellent">Excellent</option>
                <option value="Good">Good</option>
                <option value="Fair">Fair</option>
            </select>
            </div>

            <div class="mb-3">
            <label for="confidenceLevel" class="form-label">Rate your confidence in teaching the selected subjects (1–5) <span class="text-danger">*</span></label>
            <input type="number" min="1" max="5" class="form-control" id="confidenceLevel" name="confidenceLevel" required>
            </div>

            <button type="submit" class="btn btn-primary w-15">Submit Application</button>
            </form>
        </div>
    </div>
</div>
</div>

<script>
const subjectsWrapper = document.getElementById('subjectsWrapper');
const addSubjectBtn = document.getElementById('addSubjectBtn');

addSubjectBtn.addEventListener('click', function () {
    const firstGroup = subjectsWrapper.querySelector('.subject-group');
    const clone = firstGroup.cloneNode(true);

    // reset dropdown
    clone.querySelector('select').value = "";

    // create remove icon button (only for clones)
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-outline-danger remove-subject-btn d-flex align-items-center';
    removeBtn.innerHTML = '<span class="material-icons">close</span>';

    clone.appendChild(removeBtn);
    subjectsWrapper.appendChild(clone);
});

// remove subject
subjectsWrapper.addEventListener('click', function (e) {
    if (e.target.closest('.remove-subject-btn')) {
        e.target.closest('.subject-group').remove();
    }
});

// Show/hide tutoring experience fields
const tutorYes = document.getElementById('tutorYes');
const tutorNo = document.getElementById('tutorNo');
const experienceFields = document.getElementById('experienceFields');

tutorYes.addEventListener('change', () => {
    experienceFields.style.display = 'block';
    document.getElementById('subjectsTaught').required = true;
    document.getElementById('teachingDuration').required = true;
    document.getElementById('teachingType').required = true;
});

tutorNo.addEventListener('change', () => {
    experienceFields.style.display = 'none';
    document.getElementById('subjectsTaught').required = false;
    document.getElementById('teachingDuration').required = false;
    document.getElementById('teachingType').required = false;
});

// Set study duration based on starting and ending year
const startingYearInput = document.getElementById('startingYear');
const endingYearInput = document.getElementById('endingYear');
const studyDurationInput = document.getElementById('studyDuration');

function calculateStudyDuration() {
    studyDurationInput.value = '';

    if (!startingYearInput.value || !endingYearInput.value) return;

    const start = new Date(startingYearInput.value);
    const end = new Date(endingYearInput.value);

    let years = end.getFullYear() - start.getFullYear();
    let months = end.getMonth() - start.getMonth();

    if (months < 0) {
        years--;
        months += 12;
    }

    if (end.getDate() < start.getDate()) {
        months--;
        if (months < 0) {
            years--;
            months += 12;
        }
    }

    const totalMonths = years * 12 + months;

    // less than 1 year
    if (totalMonths < 12) {
        endingYearInput.setCustomValidity(
            'Study duration must be at least 1 year.'
        );
        endingYearInput.reportValidity();
        return;
    }

    endingYearInput.setCustomValidity('');

    // store numeric value (important for backend)
    studyDurationInput.value = totalMonths;
}

startingYearInput.addEventListener('change', function () {
    endingYearInput.min = this.value;
    calculateStudyDuration();
});

endingYearInput.addEventListener('change', calculateStudyDuration);

const gpaInput = document.getElementById('currentGPA');
gpaInput.addEventListener('input', () => {
    if (parseFloat(gpaInput.value) > 4) {
        gpaInput.setCustomValidity('GPA cannot exceed 4.00.');
    } else {
        gpaInput.setCustomValidity('');
    }
});
</script>
@endsection