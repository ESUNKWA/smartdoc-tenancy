<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmailService
{
    public function send($recipients, $subject, $message)
    {
        try {

            $response = Http::post(env('EKWATECH_EMAIL_API'), [
                'recipients' => (array) $recipients,
                'subject' => $subject,
                'body' => $message,
            ]);

            return $response->successful();

        } catch (\Exception $e) {

            Log::error('Erreur envoi email : ' . $e->getMessage());
            return false;

        }
    }
}