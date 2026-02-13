@extends('layouts.sidebar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        body { display: block; height: auto; }
        .content-area { padding: 2rem 0; }
        
        .contacts-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #F0E2B6;
        }

        .header-left h1 {
            color: #754C00;
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .header-left p {
            color: #8A6100;
            margin: 0.5rem 0 0 0;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .contacts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .contact-card {
            background: #FFFFFF;
            border: 1px solid #E8D4A8;
            border-left: 5px solid #C4932F;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .contact-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(117, 76, 0, 0.08);
            border-color: #C4932F;
        }

        .contact-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c2c2c;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .contact-info-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .contact-detail {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #555;
            font-size: 0.95rem;
        }

        .detail-icon {
            width: 18px;
            height: 18px;
            color: #C4932F;
            flex-shrink: 0;
        }

        .contact-label {
            font-weight: 600;
            color: #8A6100;
            min-width: 100px;
        }

        .contact-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #F0E2B6;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.2s ease;
            border: none;
            cursor: pointer;
            flex: 1;
        }

        .btn-add {
            background: #C4932F;
            color: white;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(196, 147, 47, 0.2);
            flex: none;
        }

        .btn-add:hover {
            background: #B0801E;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(196, 147, 47, 0.3);
        }

        .btn-edit {
            background: #FDF4E3;
            color: #8A6100;
            border: 1px solid #E8D4A8;
        }

        .btn-edit:hover {
            background: #F9E5BA;
            color: #754C00;
        }

        .btn-delete {
            background: #FFF5F5;
            color: #E53E3E;
            border: 1px solid #FED7D7;
        }

        .btn-delete:hover {
            background: #FED7D7;
            color: #C53030;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: #FFFFFF;
            border-radius: 20px;
            border: 2px dashed #E8D4A8;
            color: #8A6100;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .count-badge {
            background: #F9E5BA;
            color: #754C00;
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            border: 1px solid #E8D4A8;
        }

        /* SVG Icons Inline */
        .icon { width: 20px; height: 20px; vertical-align: middle; }
    </style>
@endpush

@section('content')
<div class="contacts-header">
    <div class="header-left">
        <h1>Emergency Contacts</h1>
        <p>
            Keep your loved ones informed during emergencies.
            <span class="count-badge">{{ $contacts->count() }} / {{ $maxContacts }} Slots Filled</span>
        </p>
    </div>
    @if($canAddMore)
        <a href="{{ route('emergency.contacts.create') }}" class="btn btn-add">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Contact
        </a>
    @endif
</div>

@if(session('success'))
    <div style="background: #ECFDF5; color: #065F46; padding: 1rem; border-radius: 12px; border: 1px solid #A7F3D0; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: #FEF2F2; color: #991B1B; padding: 1rem; border-radius: 12px; border: 1px solid #FEE2E2; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        {{ session('error') }}
    </div>
@endif

@if($contacts->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">📇</div>
        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem;">No Contacts Found</h2>
        <p style="margin-bottom: 2rem; color: #666;">You haven't added any emergency contacts yet. We recommend adding at least two.</p>
        @if($canAddMore)
            <a href="{{ route('emergency.contacts.create') }}" class="btn btn-add" style="display: inline-flex;">
                Add Your First Contact
            </a>
        @endif
    </div>
@else
    <div class="contacts-grid">
        @foreach($contacts as $contact)
            <div class="contact-card">
                <div class="contact-name">
                    <svg class="detail-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    {{ $contact->name }}
                </div>

                <div class="contact-info-list">
                    <div class="contact-detail">
                        <svg class="detail-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span class="contact-label">Phone</span>
                        <span>{{ $contact->phone }}</span>
                    </div>

                    <div class="contact-detail">
                        <svg class="detail-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 012 2H3a2 2 0 012-2zm0-11V7a2 2 0 012-2h10a2 2 0 012 2v1m-14 0h14"></path></svg>
                        <span class="contact-label">Email</span>
                        <span style="word-break: break-all;">{{ $contact->email }}</span>
                    </div>

                    <div class="contact-detail">
                        <svg class="detail-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="contact-label">Relationship</span>
                        <span>{{ $contact->relationship }}</span>
                    </div>
                </div>

                <div class="contact-actions">
                    <a href="{{ route('emergency.contacts.edit', $contact) }}" class="btn btn-edit">
                        Edit
                    </a>
                    <form action="{{ route('emergency.contacts.destroy', $contact) }}" method="POST" style="display: inline; flex: 1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete"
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
