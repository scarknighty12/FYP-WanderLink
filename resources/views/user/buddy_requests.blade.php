@extends('layouts.sidebar')

@push('styles')
<style>
    .requests-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 16px;
        margin-top: 14px;
    }

    .request-card {
        border: 2px solid #D6A646;
        border-radius: 14px;
        padding: 14px 16px;
        background: #fff;
    }

    .request-title {
        font-weight: 700;
        margin-bottom: 6px;
        color: #3A2A00;
    }

    .request-meta {
        color: #555;
        margin-bottom: 10px;
    }

    .status-chip {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff4d5;
        color: #8b5a00;
        border: 1px solid #d6a646;
    }

    .status-approved {
        background: #e7f6e7;
        color: #1a7f37;
        border: 1px solid #6ac085;
    }

    .status-rejected {
        background: #fde8e8;
        color: #b42318;
        border: 1px solid #f0b3ae;
    }

    .actions {
        display: flex;
        gap: 8px;
        margin-top: 10px;
    }

    .action-btn {
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 600;
        cursor: pointer;
        color: #fff;
        min-width: 90px;
    }

    .action-btn.approve {
        background: #1a7f37;
    }

    .action-btn.approve:hover {
        background: #14632b;
    }

    .action-btn.reject {
        background: #b42318;
    }

    .action-btn.reject:hover {
        background: #8f1c13;
    }

    .view-itineraries-btn {
        background: #3A2A00;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        margin-top: 10px;
    }

    .view-itineraries-btn:hover {
        background: #5a3a00;
    }

    .alert-banner {
        background: #fff4d5;
        border: 2px solid #d6a646;
        padding: 12px 14px;
        border-radius: 12px;
        color: #6b4b00;
        margin-bottom: 12px;
    }

    .empty-state {
        text-align: center;
        padding: 32px;
        color: #999;
    }
</style>
@endpush

@section('content')

<h2 class="welcome-title">Buddy Requests</h2>

@if (session('status'))
    <div class="alert-banner">
        {{ session('status') }}
    </div>
@endif

<h3 class="section-title">Incoming</h3>

<div class="requests-grid">
    @forelse ($incoming as $request)
        <div class="request-card">
            <div class="request-title">
                {{ $request->sender->userName }}
            </div>

            <div class="request-meta">
                Sent {{ $request->created_at->diffForHumans() }}
            </div>

            <span class="status-chip status-{{ $request->status }}">
                {{ $request->status }}
            </span>

            @if ($request->status === 'pending')
                <div class="actions">
                    <form method="POST" action="{{ route('buddy.requests.update', $request) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="approved">

                        <button type="submit" class="action-btn approve">
                            Approve
                        </button>
                    </form>

                    <form method="POST" action="{{ route('buddy.requests.update', $request) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">

                        <button type="submit" class="action-btn reject">
                            Reject
                        </button>
                    </form>
                </div>
            @elseif ($request->status === 'approved')
                <a href="{{ route('itineraries.made', $request->sender->userName) }}"
                   class="view-itineraries-btn">
                    View Itineraries
                </a>
            @endif
        </div>
    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            No incoming requests.
        </div>
    @endforelse
</div>

<h3 class="section-title" style="margin-top: 22px;">
    Sent
</h3>

<div class="requests-grid">
    @forelse ($outgoing as $request)
        <div class="request-card">
            <div class="request-title">
                {{ $request->receiver->userName }}
            </div>

            <div class="request-meta">
                Sent {{ $request->created_at->diffForHumans() }}
            </div>

            <span class="status-chip status-{{ $request->status }}">
                {{ $request->status }}
            </span>

            @if ($request->status === 'approved')
                <a href="{{ route('itineraries.made', $request->receiver->userName) }}"
                   class="view-itineraries-btn">
                    View Itineraries
                </a>
            @endif
        </div>
    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            No sent requests yet.
        </div>
    @endforelse
</div>

@endsection
