<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Itinerary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    private array $exchangeRates = [
        'GBP' => 5.85,
        'USD' => 4.70,
        'SGD' => 3.48,
        'EUR' => 5.05,
        'JPY' => 0.031,
        'AUD' => 3.05,
        'CNY' => 0.64,
        'KRW' => 0.0035,
        'THB' => 0.13,
        'INR' => 0.056,
        'MYR' => 1.00,
    ];

    private array $categories = [
        'Food',
        'Transportation',
        'Entertainment',
        'Others',
    ];

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Get all trips where user is owner or participant
        $ownedTrips = $user->itineraries()->with('expenses')->get();
        $joinedTrips = $user->joinedTrips()->with('expenses')->get();

        // Merge and remove duplicates
        $trips = $ownedTrips->merge($joinedTrips)->unique('id');

        // Calculate totals for each trip
        $userId = $user->id;
        $tripsWithTotals = $trips->map(function ($trip) use ($userId) {
            $totalExpensesMYR = $trip->expenses->sum('converted_amount_myr');
            $expenseCount = $trip->expenses->count();
            $participantCount = $trip->joinedUsers()->count() + 1;

            return (object)[
                'id' => $trip->id,
                'trip_name' => $trip->trip_name,
                'departure_date' => $trip->departure_date,
                'end_date' => $trip->end_date,
                'total_expenses_myr' => $totalExpensesMYR,
                'expense_count' => $expenseCount,
                'participant_count' => $participantCount,
                'is_owner' => $trip->user_id === $userId,
            ];
        })->sortByDesc('departure_date');

        // Calculate grand totals
        $grandTotalMYR = $tripsWithTotals->sum('total_expenses_myr');
        $totalExpenseRecords = $tripsWithTotals->sum('expense_count');

        return view('user.expense_history', [
            'trips' => $tripsWithTotals,
            'grandTotalMYR' => $grandTotalMYR,
            'totalExpenseRecords' => $totalExpenseRecords,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Get trips where user is either owner or participant
        $ownedTrips = $user->itineraries()->whereDate('departure_date', '>=', now()->toDateString())->get();
        $joinedTrips = $user->joinedTrips()->whereDate('departure_date', '>=', now()->toDateString())->get();

        // Merge and remove duplicates
        $trips = $ownedTrips->merge($joinedTrips)->unique('id');

        return view('user.expense_splitter', [
            'trips' => $trips,
            'currencies' => array_keys($this->exchangeRates),
            'categories' => $this->categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'itinerary_id' => ['required', 'exists:itineraries,id'],
            'expenses' => ['required', 'array', 'min:1'],
            'expenses.*.category' => ['required', 'in:Food,Transportation,Entertainment,Others'],
            'expenses.*.description' => ['nullable', 'string', 'max:255'],
            'expenses.*.amount' => ['required', 'numeric', 'min:0.01'],
            'expenses.*.currency' => ['required', 'in:' . implode(',', array_keys($this->exchangeRates))],
        ]);

        // Verify user is owner or participant of the trip
        $itinerary = Itinerary::findOrFail($data['itinerary_id']);
        $isOwner = $itinerary->user_id === $user->id;
        $isParticipant = $itinerary->joinedUsers()->where('user_id', $user->id)->exists();

        if (!$isOwner && !$isParticipant) {
            return back()->with('error', 'You can only add expenses to trips you are part of.');
        }

        foreach ($data['expenses'] as $expenseData) {
            $currency = $expenseData['currency'];
            $amount = $expenseData['amount'];
            $exchangeRate = $this->exchangeRates[$currency];
            $convertedAmount = $amount * $exchangeRate;

            Expense::create([
                'itinerary_id' => $itinerary->id,
                'category' => $expenseData['category'],
                'description' => $expenseData['description'] ?? null,
                'amount' => $amount,
                'currency' => $currency,
                'exchange_rate' => $exchangeRate,
                'converted_amount_myr' => $convertedAmount,
            ]);
        }

        return redirect()
            ->route('expense.breakdown', ['itinerary' => $itinerary->id])
            ->with('success', 'Expenses added successfully.');
    }

    public function show(Request $request, Itinerary $itinerary): View|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Verify user is owner or participant of the trip
        $isOwner = $itinerary->user_id === $user->id;
        $isParticipant = $itinerary->joinedUsers()->where('user_id', $user->id)->exists();

        if (!$isOwner && !$isParticipant) {
            return back()->with('error', 'You can only view expenses for trips you are part of.');
        }

        $expenses = $itinerary->expenses()->latest()->get();

        $totalExpensesMYR = $expenses->sum('converted_amount_myr');

        // Count owner + all joined participants
        $participantCount = $itinerary->joinedUsers()->count() + 1;

        $totalPerPerson = $participantCount > 0 ? $totalExpensesMYR / $participantCount : 0;

        // Get all participants including owner
        $owner = $itinerary->user;
        $participants = $itinerary->joinedUsers;

        // Attach itinerary to each expense to avoid N+1 queries in getPerPersonAmount()
        foreach ($expenses as $expense) {
            $expense->setRelation('itinerary', $itinerary);
        }

        return view('user.expense_breakdown', [
            'itinerary' => $itinerary,
            'expenses' => $expenses,
            'totalExpensesMYR' => $totalExpensesMYR,
            'participantCount' => $participantCount,
            'totalPerPerson' => $totalPerPerson,
            'owner' => $owner,
            'participants' => $participants,
        ]);
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Get all trips owned by user
        $ownedTripIds = $user->itineraries()->pluck('id');

        // Delete all expenses from owned trips
        Expense::whereIn('itinerary_id', $ownedTripIds)->delete();

        return redirect()
            ->route('expense.history')
            ->with('success', 'All expense history has been cleared.');
    }
}
