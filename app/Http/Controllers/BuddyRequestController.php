<?php

namespace App\Http\Controllers;

use App\Models\BuddyRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuddyRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $incoming = BuddyRequest::with('sender')
            ->where('receiver_id', $user->id)
            ->latest()
            ->get();

        $outgoing = BuddyRequest::with('receiver')
            ->where('sender_id', $user->id)
            ->latest()
            ->get();

        return view('user.buddy_requests', [
            'incoming' => $incoming,
            'outgoing' => $outgoing,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'receiver_id' => 'required|integer|exists:users,id',
        ]);

        if ($validated['receiver_id'] === $user->id) {
            return back()->with('status', 'You cannot send a request to yourself.');
        }

        $receiver = User::findOrFail($validated['receiver_id']);

        $existing = BuddyRequest::where(function ($query) use ($user, $receiver) {
            $query->where('sender_id', $user->id)
                ->where('receiver_id', $receiver->id);
        })->orWhere(function ($query) use ($user, $receiver) {
            $query->where('sender_id', $receiver->id)
                ->where('receiver_id', $user->id);
        })->first();

        if ($existing) {
            $direction = $existing->sender_id === $user->id ? 'You already sent a' : 'This user already sent you a';
            return back()->with('status', $direction . " {$existing->status} request.");
        }

        BuddyRequest::create([
            'sender_id' => $user->id,
            'receiver_id' => $receiver->id,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Request sent.');
    }

    public function update(BuddyRequest $buddyRequest, Request $request)
    {
        $userId = Auth::id();

        if ($buddyRequest->receiver_id !== $userId) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $buddyRequest->update(['status' => $validated['status']]);

        return back()->with('status', 'Request ' . $validated['status'] . '.');
    }
}
