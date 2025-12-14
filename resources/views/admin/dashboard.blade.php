@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h2 class="mb-1">Welcome, {{ Auth::user()->profile->full_name }}!</h2>
    <p class="text-muted">Keep up the great work! Nothing is impossible unless you give up.</p>
@endsection
