@extends('layouts.sidebar')

@section('content')
<div class="expense-breakdown-container">
    <h2 class="welcome-title">Expense Breakdown</h2>

    <!-- Trip Info -->
    <div class="trip-info" style="background: #fff8e1; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ffe082;">
        <h3 style="margin: 0 0 10px 0; color: #f57f17;">{{ $itinerary->trip_name }}</h3>
        <p style="margin: 5px 0; color: #8d6e63;">
            <strong>Departure:</strong> {{ $itinerary->departure_date->format('M d, Y') }}
            <span style="margin: 0 10px;">|</span>
            <strong>End:</strong> {{ $itinerary->end_date->format('M d, Y') }}
        </p>
        <p style="margin: 5px 0; color: #8d6e63;">
            <strong>Trip Owner:</strong> {{ $owner->userName }}
        </p>
    </div>

    <!-- Summary -->
    <div class="summary-section" style="background: #fff9c4; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fff59d;">
        <h3 style="margin: 0 0 15px 0; color: #f57f17;">Cost Summary</h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div style="background: #ffffff; padding: 15px; border-radius: 8px; text-align: center; box-shadow: 0 2px 4px rgba(245, 127, 23, 0.1);">
                <p style="margin: 0; color: #8d6e63; font-size: 14px;">Total Expenses</p>
                <p style="margin: 5px 0 0 0; font-size: 24px; font-weight: bold; color: #f57f17;">
                    RM {{ number_format($totalExpensesMYR, 2) }}
                </p>
            </div>

            <div style="background: #ffffff; padding: 15px; border-radius: 8px; text-align: center; box-shadow: 0 2px 4px rgba(245, 127, 23, 0.1);">
                <p style="margin: 0; color: #8d6e63; font-size: 14px;">Total Participants</p>
                <p style="margin: 5px 0 0 0; font-size: 24px; font-weight: bold; color: #f57f17;">
                    {{ $participantCount }}
                </p>
            </div>

            <div style="background: #ffffff; padding: 15px; border-radius: 8px; text-align: center; box-shadow: 0 2px 4px rgba(245, 127, 23, 0.1);">
                <p style="margin: 0; color: #8d6e63; font-size: 14px;">Each Person Pays</p>
                <p style="margin: 5px 0 0 0; font-size: 24px; font-weight: bold; color: #f9a825;">
                    RM {{ number_format($totalPerPerson, 2) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Participants -->
    <div class="participants-section" style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 15px 0; color: #f57f17;">Participants</h3>
        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            <div style="background: #f9a825; color: white; padding: 8px 16px; border-radius: 20px; font-size: 14px;">
                {{ $owner->userName }} (Owner)
            </div>
            @foreach($participants as $participant)
                <div style="background: #ffe082; color: #5d4037; padding: 8px 16px; border-radius: 20px; font-size: 14px;">
                    {{ $participant->userName }}
                </div>
            @endforeach
        </div>
    </div>

    <!-- Expenses List -->
    <div class="expenses-section">
        <h3 style="margin: 0 0 15px 0; color: #f57f17;">Expense Details</h3>

        @if($expenses->count() > 0)
            <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(245, 127, 23, 0.15); border: 1px solid #ffe082;">
                @foreach($expenses as $expense)
                    <div style="padding: 15px; border-bottom: 1px solid #fff9c4; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                                <span style="background: {{ getCategoryColor($expense->category) }}; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                    {{ $expense->category }}
                                </span>
                                @if($expense->description)
                                    <span style="color: #5d4037; font-weight: 500;">{{ $expense->description }}</span>
                                @endif
                            </div>
                            <div style="color: #8d6e63; font-size: 13px;">
                                {{ $expense->amount }} {{ $expense->currency }}
                                @if($expense->currency !== 'MYR')
                                    (Rate: {{ $expense->exchange_rate }})
                                @endif
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: bold; color: #f57f17; font-size: 18px;">
                                RM {{ number_format($expense->converted_amount_myr, 2) }}
                            </div>
                            <div style="color: #8d6e63; font-size: 12px;">
                                Each: RM {{ number_format($expense->getPerPersonAmount(), 2) }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="background: #fff8e1; padding: 30px; border-radius: 8px; text-align: center; color: #8d6e63; border: 1px solid #ffe082;">
                <p style="margin: 0;">No expenses added yet for this trip.</p>
                <a href="{{ route('expense.splitter') }}" style="color: #f9a825; text-decoration: none; font-weight: 500; margin-top: 10px; display: inline-block;">
                    Add Expenses
                </a>
            </div>
        @endif
    </div>

    <!-- Back Button -->
    <div style="margin-top: 20px;">
        <a href="{{ route('expense.splitter') }}" style="display: inline-block; padding: 10px 20px; background: #f9a825; color: white; text-decoration: none; border-radius: 8px;">
            Add More Expenses
        </a>
        <a href="{{ route('my.trips') }}" style="display: inline-block; padding: 10px 20px; background: #8d6e63; color: white; text-decoration: none; border-radius: 8px; margin-left: 10px;">
            Back to My Trips
        </a>
    </div>
</div>

@php
function getCategoryColor($category) {
    $colors = [
        'Food' => '#f57c00',
        'Transportation' => '#f9a825',
        'Entertainment' => '#ffb300',
        'Others' => '#8d6e63',
    ];
    return $colors[$category] ?? '#8d6e63';
}
@endphp

@push('styles')
<style>
    .expense-breakdown-container {
        max-width: 900px;
    }
</style>
@endpush
@endsection
