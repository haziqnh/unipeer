@extends('layouts.learner')

@section('content')
<div class="container py-4">

    {{-- Back Button --}}
    <a href="javascript:window.history.back();" class="btn btn-outline-secondary mb-3">
        ← Back
    </a>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Your Notifications</h3>

        <a href="{{ route('notifications.readAll') }}" class="btn btn-sm btn-primary">
            Mark All as Read
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">
            Notifications
        </div>

        <div class="card-body p-0">

            @if ($notifications->count() == 0)
            <div class="p-4 text-center text-muted">
                No notifications yet.
            </div>
            @else

            <div class="table-responsive">
                <table class="table table-hover mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 50%">Message</th>
                            <th style="width: 100px">Received</th>
                            <th style="width: 100px">Status</th>
                            <th style="width: 150px"></th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($notifications as $n)

                        <tr class="{{ is_null($n->pivot->read_at) ? 'table-warning' : '' }}">

                            {{-- Title + Body --}}
                            <td>
                                <div class="fw-semibold {{ is_null($n->pivot->read_at) ? '' : 'text-dark' }}">
                                    {{ $n->title }}
                                </div>

                                <div class="text-muted small">
                                    {{ $n->body }}
                                </div>
                            </td>

                            {{-- Time --}}
                            <td class="text-muted small">
                                {{ $n->created_at->diffForHumans() }}
                            </td>

                            {{-- Status --}}
                            <td>
                                @if(is_null($n->pivot->read_at))
                                <span class="badge bg-warning text-dark">Unread</span>
                                @else
                                <span class="badge bg-secondary">Read</span>
                                @endif
                            </td>

                            {{-- Mark as Read --}}
                            <td>
                                @if(is_null($n->pivot->read_at))
                                <a href="{{ route('notifications.read', $n->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    Mark as Read
                                </a>
                                @endif
                            </td>

                        </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

            @endif
        </div>
    </div>

    <div class="mt-3">
        {{ $notifications->links() }}
    </div>

</div>
@endsection