@extends('layouts.learner')

@section('title', 'Learner Dashboard')

@section('content')
    <h2 class="mb-1">Welcome, {{ Auth::user()->name }}!</h2>
    <p class="text-muted">Keep up the great work! Nothing is impossible unless you give up.</p>
@endsection
