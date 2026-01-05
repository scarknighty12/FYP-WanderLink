<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EmergencyContactController extends Controller
{
    const MAX_CONTACTS = 3;

    public function index()
    {
        $user = Auth::user();
        $contacts = $user->emergencyContacts()->latest()->get();
        $canAddMore = $contacts->count() < self::MAX_CONTACTS;

        return view('user.emergency_contacts_index', [
            'contacts' => $contacts,
            'canAddMore' => $canAddMore,
            'maxContacts' => self::MAX_CONTACTS,
        ]);
    }

    public function create()
    {
        $user = Auth::user();
        $contactCount = $user->emergencyContacts()->count();

        if ($contactCount >= self::MAX_CONTACTS) {
            return redirect()
                ->route('emergency.contacts.index')
                ->with('error', "You can only add a maximum of " . self::MAX_CONTACTS . " emergency contacts.");
        }

        return view('user.emergency_contact_form', [
            'relationships' => $this->getRelationshipOptions(),
            'contact' => null,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'relationship' => ['required', 'string', Rule::in($this->getRelationshipOptions())],
        ]);

        if ($user->emergencyContacts()->count() >= self::MAX_CONTACTS) {
            return back()
                ->withInput()
                ->with('error', "Maximum limit of " . self::MAX_CONTACTS . " emergency contacts reached.");
        }

        $user->emergencyContacts()->create($validated);

        return redirect()
            ->route('emergency.contacts.index')
            ->with('success', 'Emergency contact added successfully.');
    }

    public function edit(EmergencyContact $emergencyContact)
    {
        $this->authorizeContact($emergencyContact);

        return view('user.emergency_contact_form', [
            'relationships' => $this->getRelationshipOptions(),
            'contact' => $emergencyContact,
        ]);
    }

    public function update(Request $request, EmergencyContact $emergencyContact)
    {
        $this->authorizeContact($emergencyContact);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'relationship' => ['required', 'string', Rule::in($this->getRelationshipOptions())],
        ]);

        $emergencyContact->update($validated);

        return redirect()
            ->route('emergency.contacts.index')
            ->with('success', 'Emergency contact updated successfully.');
    }

    public function destroy(EmergencyContact $emergencyContact)
    {
        $this->authorizeContact($emergencyContact);

        $emergencyContact->delete();

        return redirect()
            ->route('emergency.contacts.index')
            ->with('success', 'Emergency contact deleted successfully.');
    }

    private function authorizeContact(EmergencyContact $emergencyContact): void
    {
        if ($emergencyContact->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }

    private function getRelationshipOptions(): array
    {
        return ['Mother', 'Father', 'Sibling', 'Cousin', 'Spouse', 'Others'];
    }
}
