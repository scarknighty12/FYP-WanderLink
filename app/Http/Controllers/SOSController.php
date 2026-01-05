<?php

namespace App\Http\Controllers;

use App\Jobs\SendSOSAlertsJob;
use App\Jobs\SendGuestSOSAlertJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class SOSController extends Controller
{
    public function trigger(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Rate limiting: 5-minute cooldown
        $cooldownKey = "sos:cooldown:{$user->id}";
        if (Cache::has($cooldownKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Please wait before triggering another SOS alert'
            ], 429);
        }

        // Check for emergency contacts
        $contactsCount = $user->emergencyContacts()->count();
        if ($contactsCount === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No emergency contacts configured.',
                'redirect' => route('emergency.contacts.index')
            ], 400);
        }

        try {
            $timestamp = now()->format('Y-m-d H:i:s');

            // Dispatch job to queue
            dispatch(new SendSOSAlertsJob($user->id, $timestamp));

            // Set 5-minute cooldown
            Cache::put($cooldownKey, true, now()->addMinutes(2));

            Log::info("SOS triggered", [
                'user_id' => $user->id,
                'contacts_count' => $contactsCount,
                'timestamp' => $timestamp
            ]);

            return response()->json([
                'success' => true,
                'message' => "SOS alert sent to {$contactsCount} emergency contact(s)",
                'contacts_notified' => $contactsCount,
                'timestamp' => $timestamp
            ]);

        } catch (\Exception $e) {
            Log::error("SOS trigger failed", [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send SOS alert. Please try again.'
            ], 500);
        }
    }

    public function status(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['authenticated' => false], 401);
        }

        $cooldownKey = "sos:cooldown:{$user->id}";
        $contactsCount = $user->emergencyContacts()->count();

        return response()->json([
            'authenticated' => true,
            'has_contacts' => $contactsCount > 0,
            'contacts_count' => $contactsCount,
            'can_trigger' => !Cache::has($cooldownKey),
            'cooldown_active' => Cache::has($cooldownKey)
        ]);
    }

    /**
     * Handle SOS trigger for guest users (no authentication required)
     */
    public function guestTrigger(Request $request): JsonResponse
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email',
            'message' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Rate limiting based on IP address
        $ipAddress = $request->ip();
        $cooldownKey = "sos:guest:cooldown:{$ipAddress}";

        if (Cache::has($cooldownKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Please wait before triggering another SOS alert'
            ], 429);
        }

        try {
            $timestamp = now()->format('Y-m-d H:i:s');

            // Send email directly (synchronous for guest SOS)
            Mail::send('emails.guest-sos-alert', [
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'message' => $request->message ?? 'Emergency SOS alert',
                'timestamp' => $timestamp,
                'ipAddress' => $ipAddress,
            ], function ($message) use ($request) {
                $message->to($request->email)
                    ->subject('🚨 URGENT: WanderLink SOS Alert');
            });

            // Set 5-minute cooldown for guest
            Cache::put($cooldownKey, true, now()->addMinutes(5));

            Log::info("Guest SOS triggered", [
                'ip' => $ipAddress,
                'name' => $request->name,
                'email' => $request->email,
                'timestamp' => $timestamp
            ]);

            return response()->json([
                'success' => true,
                'message' => 'SOS alert sent successfully!',
                'timestamp' => $timestamp
            ]);

        } catch (\Exception $e) {
            Log::error("Guest SOS trigger failed", [
                'ip' => $ipAddress,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send SOS alert. Please try again.'
            ], 500);
        }
    }
}
