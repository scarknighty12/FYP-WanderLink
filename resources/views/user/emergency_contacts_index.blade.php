@extends('layouts.sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .content-area { padding: 2rem; }
        .contacts-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .contacts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        .contact-card {
            background: #FFF9E6;
            border: 2px solid #D1A24A;
            border-radius: 16px;
            padding: 1.5rem;
            transition: 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .contact-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c2c2c;
            margin-bottom: 0.5rem;
        }
        .contact-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #555;
            margin-bottom: 0.4rem;
        }
        .contact-label {
            font-weight: 600;
            color: #C4932F;
            font-size: 0.9rem;
        }
        .contact-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #E8D4A8;
        }
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #C4932F;
            color: white;
        }
        .btn-primary:hover {
            background: #B0801E;
        }
        .btn-secondary {
            background: #E8D4A8;
            color: #5c4a1f;
        }
        .btn-secondary:hover {
            background: #D8C498;
        }
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: #FFF9E6;
            border-radius: 16px;
            border: 2px dashed #D1A24A;
        }
        .count-badge {
            background: #C4932F;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
@endpush

@section('content')
<div class="contacts-header">
    <div>
        <h1 class="auth-title" style="margin-bottom: 0.5rem;">Emergency Contacts</h1>
        <p style="color: #666; margin: 0;">
            <span class="count-badge">{{ $contacts->count() }}/{{ $maxContacts }}</span> contacts added
        </p>
    </div>
    @if($canAddMore)
        <a href="{{ route('emergency.contacts.create') }}" class="btn btn-primary">
            + Add Contact
        </a>
    @endif
</div>

@if(session('success'))
    <p style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
        {{ session('success') }}
    </p>
@endif

@if(session('error'))
    <p style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
        {{ session('error') }}
    </p>
@endif

@if($contacts->isEmpty())
    <div class="empty-state">
        <p style="font-size: 1.2rem; color: #666; margin-bottom: 1rem;">
            No emergency contacts added yet.
        </p>
        @if($canAddMore)
            <a href="{{ route('emergency.contacts.create') }}" class="btn btn-primary">
                + Add Your First Contact
            </a>
        @endif
    </div>
@else
    <div class="contacts-grid">
        @foreach($contacts as $contact)
            <div class="contact-card">
                <div class="contact-name">{{ $contact->name }}</div>

                <div class="contact-detail">
                    <span class="contact-label">Phone:</span>
                    <span>{{ $contact->phone }}</span>
                </div>

                <div class="contact-detail">
                    <span class="contact-label">Email:</span>
                    <span>{{ $contact->email }}</span>
                </div>

                <div class="contact-detail">
                    <span class="contact-label">Relationship:</span>
                    <span>{{ $contact->relationship }}</span>
                </div>

                <div class="contact-actions">
                    <a href="{{ route('emergency.contacts.edit', $contact) }}" class="btn btn-secondary">
                        Edit
                    </a>
                    <form action="{{ route('emergency.contacts.destroy', $contact) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this contact?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
