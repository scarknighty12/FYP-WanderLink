@extends('layouts.sidebar')

@section('content')
<div class="expense-page">
    <div class="page-header">
        <h2 class="page-title">Travel Expense Splitter</h2>
    </div>

    <form action="{{ route('expense.store') }}" method="POST" id="expenseForm" class="expense-form">
        @csrf
        <input type="hidden" id="participantCount" name="participant_count" value="1">

        <!-- Settings Section -->
        <div class="settings-section">
            <div class="form-row">
                <!-- Trip Selection -->
                <div class="form-col-half">
                    <label class="form-label">Trip Name</label>
                    <div class="form-select-wrapper">
                        <select name="itinerary_id" class="form-select" required id="tripSelect">
                            <option value="">Select a trip</option>
                            @foreach($trips as $trip)
                                <option value="{{ $trip->id }}" data-participant-count="{{ $trip->joinedUsers()->count() + 1 }}">{{ $trip->trip_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('itinerary_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Currency Selection (Global) -->
                <div class="form-col-half">
                    <label class="form-label">Base Currency</label>
                    <div class="form-select-wrapper">
                        <select class="form-select" id="globalCurrency" required>
                            @foreach($currencies as $currency)
                                <option value="{{ $currency }}" {{ $loop->first ? 'selected' : '' }}>{{ $currency }} (to MYR)</option>
                            @endforeach
                        </select>
                    </div>
                    <p class="form-hint">All expenses will use this currency</p>
                </div>
            </div>
        </div>

        <!-- Expenses Container -->
        <div id="expensesContainer">
            <!-- First expense card -->
            <div class="expense-card" data-index="0">
                <div class="expense-card-header">
                    <span class="expense-number">Expense #1</span>
                </div>

                <div class="expense-card-body">
                    <!-- Hidden currency input -->
                    <input type="hidden" class="currency-input" name="expenses[0][currency]" value="{{ $currencies[0] ?? 'USD' }}">

                    <div class="form-row">
                        <div class="form-col-full">
                            <label class="form-label">Amount</label>
                            <div class="amount-wrapper">
                                <span class="currency-label">{{ $currencies[0] ?? 'USD' }}</span>
                                <input type="number" step="0.01" min="0.01" class="form-input amount-input" name="expenses[0][amount]" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>

                    <div class="conversion-summary">
                        <div class="summary-item converted-item">
                            <span class="summary-label">Converted (MYR)</span>
                            <span class="summary-value">RM <span class="converted-amount">0.00</span></span>
                        </div>
                        <div class="summary-item per-person-item">
                            <span class="summary-label">Per Person (<span class="participant-count-display">1</span>)</span>
                            <span class="summary-value">RM <span class="per-person-amount">0.00</span></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col-full">
                            <label class="form-label">Category</label>
                            <div class="category-buttons">
                                <button type="button" class="cat-btn category-selected" data-category="Food">
                                    <span class="cat-icon">🍽️</span>
                                    <span>Food</span>
                                </button>
                                <button type="button" class="cat-btn" data-category="Transportation">
                                    <span class="cat-icon">🚗</span>
                                    <span>Transport</span>
                                </button>
                                <button type="button" class="cat-btn" data-category="Entertainment">
                                    <span class="cat-icon">🎭</span>
                                    <span>Entertainment</span>
                                </button>
                                <button type="button" class="cat-btn" data-category="Others">
                                    <span class="cat-icon">📦</span>
                                    <span>Others</span>
                                </button>
                            </div>
                            <input type="hidden" name="expenses[0][category]" value="Food" class="category-input">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col-full">
                            <label class="form-label">Description <span class="label-optional">(optional)</span></label>
                            <input type="text" class="form-input" name="expenses[0][description]" placeholder="e.g., Lunch at restaurant" maxlength="255">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="button" class="btn btn-secondary" id="addMoreBtn">
                <span class="btn-icon">+</span>
                Add Another Expense
            </button>
            <button type="submit" class="btn btn-primary">
                <span class="btn-icon">💾</span>
                Save All Expenses
            </button>
        </div>
    </form>
</div>

@push('styles')
<style>
    /* Page Container */
    .expense-page {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px 40px;
    }

    .page-header {
        margin-bottom: 28px;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
        letter-spacing: -0.5px;
    }

    /* Form */
    .expense-form {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* Settings Section */
    .settings-section {
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 16px;
        padding: 24px;
    }

    .form-section {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        letter-spacing: 0.01em;
    }

    .label-optional {
        font-weight: 400;
        color: #9ca3af;
        font-size: 13px;
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 12px 16px;
        font-size: 15px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        color: #1f2937;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }

    .form-input::placeholder {
        color: #9ca3af;
    }

    .form-select-wrapper {
        position: relative;
    }

    .form-hint {
        font-size: 13px;
        color: #6b7280;
        margin-top: 6px;
    }

    .form-error {
        font-size: 13px;
        color: #ef4444;
        margin-top: 6px;
    }

    /* Expense Card */
    .expense-card {
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .expense-card:hover {
        border-color: #fcd34d;
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.08);
    }

    .expense-card-header {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        padding: 14px 20px;
        border-bottom: 1.5px solid #fcd34d;
    }

    .expense-number {
        font-size: 14px;
        font-weight: 600;
        color: #92400e;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .expense-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Form Grid */
    .form-row {
        display: grid;
        gap: 16px;
    }

    .form-col-half {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-col-full {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    @media (min-width: 640px) {
        .form-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Conversion Summary */
    .conversion-summary {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .summary-item {
        padding: 14px 16px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .converted-item {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 1.5px solid #fcd34d;
    }

    .per-person-item {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border: 1.5px solid #93c5fd;
    }

    .summary-label {
        font-size: 13px;
        font-weight: 500;
        color: #6b7280;
    }

    .converted-item .summary-label {
        color: #92400e;
    }

    .per-person-item .summary-label {
        color: #1e40af;
    }

    .summary-value {
        font-size: 16px;
        font-weight: 700;
    }

    .converted-item .summary-value {
        color: #78350f;
    }

    .per-person-item .summary-value {
        color: #1e3a8a;
    }

    /* Category Buttons */
    .category-buttons {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    @media (min-width: 640px) {
        .category-buttons {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .cat-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 14px 12px;
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        color: #4b5563;
        transition: all 0.2s ease;
    }

    .cat-btn:hover {
        background: #fffbeb;
        border-color: #fcd34d;
        transform: translateY(-2px);
    }

    .cat-btn.category-selected {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-color: #f59e0b;
        color: #78350f;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
    }

    .cat-icon {
        font-size: 20px;
    }

    /* Amount Wrapper with Currency Label */
    .amount-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .currency-label {
        position: absolute;
        left: 16px;
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
        pointer-events: none;
    }

    .amount-wrapper .form-input {
        padding-left: 60px;
    }

    /* Remove Button */
    .remove-btn {
        background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
        color: #991b1b;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        position: absolute;
        top: 12px;
        right: 12px;
        transition: all 0.2s ease;
    }

    .remove-btn:hover {
        background: linear-gradient(135deg, #fca5a5 0%, #f87171 100%);
        transform: translateY(-1px);
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 24px;
        font-size: 15px;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-icon {
        font-size: 16px;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #4b5563;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
        transform: translateY(-1px);
    }

    .btn-primary {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
        transform: translateY(-1px);
    }
</style>
@endpush

@push('scripts')
<script>
const exchangeRates = {
    'GBP': 5.85,
    'USD': 4.70,
    'SGD': 3.48,
    'EUR': 5.05,
    'JPY': 0.031,
    'AUD': 3.05,
    'CNY': 0.64,
    'KRW': 0.0035,
    'THB': 0.13,
    'INR': 0.056,
    'MYR': 1.00,
};

let expenseCount = 1;
let participantCount = 1;

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        // Setup global currency selector
        const globalCurrency = document.getElementById('globalCurrency');
        globalCurrency.addEventListener('change', function() {
            // Update all currency labels and hidden inputs
            updateAllCurrencyLabels(this.value);
        });

        // Setup trip selector to update participant count
        const tripSelect = document.getElementById('tripSelect');
        tripSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const newCount = parseInt(selectedOption.dataset.participantCount) || 1;
            participantCount = newCount;
            document.getElementById('participantCount').value = newCount;

            // Update all expense cards
            document.querySelectorAll('.expense-card').forEach(card => {
                updateParticipantCountDisplay(card);
                updatePerPersonAmount(card);
            });
        });

        // Setup existing expense cards
        document.querySelectorAll('.expense-card').forEach(card => {
            setupExpenseCard(card);
            updateConversion(card);
        });

        // Add more button
        document.getElementById('addMoreBtn').addEventListener('click', function() {
            addExpenseCard();
        });
    }, 100);
});

function updateAllCurrencyLabels(currency) {
    document.querySelectorAll('.expense-card').forEach(card => {
        const currencyLabel = card.querySelector('.currency-label');
        const currencyInput = card.querySelector('.currency-input');
        if (currencyLabel) currencyLabel.textContent = currency;
        if (currencyInput) currencyInput.value = currency;
        updateConversion(card);
    });
}

function setupExpenseCard(card) {
    const catButtons = card.querySelectorAll('.cat-btn');
    const catInput = card.querySelector('.category-input');

    catButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            catButtons.forEach(b => b.classList.remove('category-selected'));
            this.classList.add('category-selected');
            catInput.value = this.dataset.category;
        });
    });

    const amountInput = card.querySelector('.amount-input');
    amountInput.addEventListener('input', function() {
        updateConversion(card);
    });

    const removeBtn = card.querySelector('.remove-btn');
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            card.remove();
            updateExpenseNumbers();
        });
    }
}

function updateConversion(card) {
    const currency = card.querySelector('.currency-input').value;
    const amount = parseFloat(card.querySelector('.amount-input').value) || 0;
    const convertedSpan = card.querySelector('.converted-amount');
    const rate = exchangeRates[currency] || 1;
    const converted = (amount * rate).toFixed(2);
    convertedSpan.textContent = converted;
    updatePerPersonAmount(card);
}

function updatePerPersonAmount(card) {
    const converted = parseFloat(card.querySelector('.converted-amount').textContent) || 0;
    const perPersonSpan = card.querySelector('.per-person-amount');
    const perPerson = participantCount > 0 ? (converted / participantCount).toFixed(2) : '0.00';
    perPersonSpan.textContent = perPerson;
}

function updateParticipantCountDisplay(card) {
    const countDisplay = card.querySelector('.participant-count-display');
    if (countDisplay) {
        countDisplay.textContent = participantCount;
    }
}

function updateExpenseNumbers() {
    document.querySelectorAll('.expense-card').forEach((card, index) => {
        card.querySelector('.expense-number').textContent = `Expense #${index + 1}`;
    });
}

function addExpenseCard() {
    const container = document.getElementById('expensesContainer');
    const firstCard = document.querySelector('.expense-card');
    const newCard = firstCard.cloneNode(true);
    expenseCount++;

    newCard.querySelectorAll('[name^="expenses"]').forEach(input => {
        input.name = input.name.replace(/\[\d+\]/, `[${expenseCount}]`);
        if (input.type === 'number' || input.type === 'text') {
            input.value = '';
        }
    });

    newCard.querySelectorAll('.cat-btn').forEach(btn => {
        btn.classList.remove('category-selected');
    });
    newCard.querySelector('.cat-btn[data-category="Food"]').classList.add('category-selected');
    newCard.querySelector('.category-input').value = 'Food';

    newCard.querySelector('.converted-amount').textContent = '0.00';
    newCard.querySelector('.per-person-amount').textContent = '0.00';
    newCard.querySelector('.participant-count-display').textContent = participantCount;

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'remove-btn';
    removeBtn.textContent = 'Remove';
    newCard.style.position = 'relative';
    newCard.appendChild(removeBtn);

    newCard.querySelector('.expense-number').textContent = `Expense #${expenseCount}`;

    setupExpenseCard(newCard);
    container.appendChild(newCard);

    newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
}
</script>
@endpush
@endsection
