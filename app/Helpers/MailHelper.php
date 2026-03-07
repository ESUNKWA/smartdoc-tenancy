<?php

use Illuminate\Support\Facades\Http;

function sendEmailNotification($recipients, $subject, $message)
{
    try {
        $response = Http::post(env('EKWATECH_EMAIL_API'), [
            'recipients' => (array) $recipients,
            'subject' => $subject,
            'body' => $message,
        ]);

        return $response->successful();

    } catch (\Exception $e) {
        \Log::error('Erreur envoi email: '.$e->getMessage());
        return false;
    }
}