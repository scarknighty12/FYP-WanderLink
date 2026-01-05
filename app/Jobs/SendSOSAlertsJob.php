<?php

namespace App\Jobs;

use App\Mail\SOSAlertMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendSOSAlertsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 30;

    public function __construct(
        private int $userId,
        private string $timestamp
    ) {}

    public function handle(): void
    {
        $user = User::find($this->userId);

        if (!$user) {
            Log::error("SOS Alert: User not found", ['user_id' => $this->userId]);
            return;
        }

        $contacts = $user->emergencyContacts;

        if ($contacts->isEmpty()) {
            Log::warning("SOS Alert: No emergency contacts found", ['user_id' => $this->userId]);
            return;
        }

        foreach ($contacts as $contact) {
            // Use the actual email from emergency contact
            $recipientEmail = $contact->email;

            try {
                Mail::to($recipientEmail)->send(new SOSAlertMail(
                    recipientName: $contact->name,
                    senderName: $user->userName,
                    senderContact: $user->userContact ?? 'Not provided',
                    timestamp: $this->timestamp
                ));

                Log::info("SOS Alert sent", [
                    'user_id' => $this->userId,
                    'contact' => $contact->name,
                    'email' => $recipientEmail
                ]);
            } catch (\Exception $e) {
                Log::error("Failed to send SOS alert", [
                    'user_id' => $this->userId,
                    'contact' => $contact->name,
                    'email' => $recipientEmail,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }
}
