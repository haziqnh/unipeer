@extends('layouts.app')

@section('title', 'My Request')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">My Request</h2>
    <p class="text-muted">View your tutoring session requests and their current status.</p>
</div>

<div class="row">
    @foreach ($requests as $request)
        @if(in_array($request['status'], ['Pending', 'Approved', 'Rejected']))
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm rounded-3">
                    <div class="card-header text-white fw-semibold justify-content-between text-center 
                    @if($request['status'] == 'Approved') bg-primary 
                    @elseif($request['status'] == 'Rejected') bg-danger 
                    @else bg-warning @endif">
                        <div class="d-flex align-items-center" style="font-size: 20px;">
                            {{ $request['tutor'] }}
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-1">Subject: {{ $request['subject'] }}</p>
                        <p class="mb-2">Date: {{ $request['date'] }} | Time: {{ $request['time'] }}</p>
                        
                        <p>
                            Status:
                            @if($request['status'] === 'Pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($request['status'] === 'Approved')
                                <span class="badge bg-primary">Accepted</span>
                            @elseif($request['status'] === 'Rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>
@endsection
