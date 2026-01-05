@extends('layouts.sidebar')

@section('content')
<div class="expense-history-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 class="welcome-title" style="margin: 0;">Expense History</h2>
        <div style="display: flex; gap: 10px;">
            @if($trips->count() > 0)
            <form action="{{ route('expense.destroyAll') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear ALL expense history? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="reset-expense-btn">
                    Reset History
                </button>
            </form>
            @endif
            <a href="{{ route('expense.splitter') }}" class="add-expense-btn">
                + Add New Expenses
            </a>
        </div>
    </div>

    <!-- Grand Summary -->
    @if($trips->count() > 0)
    <div class="grand-summary" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); padding: 25px; border-radius: 12px; margin-bottom: 30px; color: white;">
        <h3 style="margin: 0 0 20px 0; font-size: 16px; opacity: 0.9;">Overall Summary</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px;">
            <div>
                <p style="margin: 0; font-size: 14px; opacity: 0.8;">Total Trips</p>
                <p style="margin: 5px 0 0 0; font-size: 32px; font-weight: bold;">{{ $trips->count() }}</p>
            </div>
            <div>
                <p style="margin: 0; font-size: 14px; opacity: 0.8;">Total Records</p>
                <p style="margin: 5px 0 0 0; font-size: 32px; font-weight: bold;">{{ $totalExpenseRecords }}</p>
            </div>
            <div>
                <p style="margin: 0; font-size: 14px; opacity: 0.8;">Total Spent</p>
                <p style="margin: 5px 0 0 0; font-size: 32px; font-weight: bold;">RM {{ number_format($grandTotalMYR, 2) }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Trips List -->
    <div class="trips-section">
        @if($trips->count() > 0)
            @foreach($trips as $trip)
            <div class="trip-card">
                <div class="trip-header">
                    <div>
                        <h3 class="trip-title">{{ $trip->trip_name }}</h3>
                        <p class="trip-dates">
                            {{ $trip->departure_date->format('M d, Y') }} - {{ $trip->end_date->format('M d, Y') }}
                        </p>
                    </div>
                    @if($trip->is_owner)
                    <span class="owner-badge">Owner</span>
                    @else
                    <span class="participant-badge">Participant</span>
                    @endif
                </div>

                <div class="trip-stats">
                    <div class="stat-item">
                        <span class="stat-label">Records</span>
                        <span class="stat-value">{{ $trip->expense_count }}</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Participants</span>
                        <span class="stat-value">{{ $trip->participant_count }}</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Total</span>
                        <span class="stat-value stat-value-primary">RM {{ number_format($trip->total_expenses_myr, 2) }}</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Per Person</span>
                        <span class="stat-value stat-value-success">RM {{ number_format($trip->total_expenses_myr / $trip->participant_count, 2) }}</span>
                    </div>
                </div>

                <div class="trip-actions">
                    <a href="{{ route('expense.breakdown', ['itinerary' => $trip->id]) }}" class="view-details-btn">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: #bdbdbd; margin-bottom: 15px;">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                <h3 style="margin: 0 0 10px 0; color: #424242;">No Expense Records Yet</h3>
                <p style="margin: 0 0 20px 0; color: #757575;">Start tracking your travel expenses by adding your first trip expenses.</p>
                <a href="{{ route('expense.splitter') }}" class="add-expense-btn">
                    Add Expenses
                </a>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .expense-history-container {
        max-width: 1000px;
    }

    .add-expense-btn {
        display: inline-block;
        padding: 12px 24px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .add-expense-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
    }

    .reset-expense-btn {
        display: inline-block;
        padding: 12px 24px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        cursor: pointer;
    }

    .reset-expense-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    }

    .trip-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .trip-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .trip-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .trip-title {
        margin: 0 0 5px 0;
        font-size: 18px;
        font-weight: 600;
        color: #212121;
    }

    .trip-dates {
        margin: 0;
        font-size: 14px;
        color: #757575;
    }

    .owner-badge {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .participant-badge {
        background: #e0e0e0;
        color: #616161;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .trip-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
        padding: 15px;
        background: #f5f5f5;
        border-radius: 8px;
    }

    .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .stat-label {
        font-size: 12px;
        color: #757575;
        margin-bottom: 5px;
    }

    .stat-value {
        font-size: 18px;
        font-weight: 600;
        color: #212121;
    }

    .stat-value-primary {
        color: #d97706;
    }

    .stat-value-success {
        color: #4caf50;
    }

    .trip-actions {
        display: flex;
        justify-content: flex-end;
    }

    .view-details-btn {
        display: inline-block;
        padding: 10px 20px;
        background: #f5f5f5;
        color: #616161;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .view-details-btn:hover {
        background: #f59e0b;
        color: white;
    }

    .empty-state {
        background: white;
        border-radius: 12px;
        padding: 60px 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .welcome-title {
        color: #212121;
    }
</style>
@endpush
@endsection
