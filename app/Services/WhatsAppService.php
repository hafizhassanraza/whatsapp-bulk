<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('whatsapp.server_url'), '/');
    }

    public function getSessionStatus(string $sessionId): array
    {
        $response = Http::get("{$this->baseUrl}/sessions/{$sessionId}/status");

        return $response->json() ?? ['error' => 'Invalid response'];
    }

    public function createSession(string $sessionId): array
    {
        $response = Http::post("{$this->baseUrl}/sessions/add", [
            'sessionId' => $sessionId,
        ]);

        return $response->json() ?? ['error' => 'Invalid response'];
    }

    public function deleteSession(string $sessionId): array
    {
        $response = Http::delete("{$this->baseUrl}/sessions/{$sessionId}");

        return $response->json() ?? ['error' => 'Invalid response'];
    }

    public function sendMessage(string $sessionId, string $jid, array $messageBody): array
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/{$sessionId}/messages/send", [
            'jid' => $jid,
            'type' => 'number',
            'message' => $messageBody,
        ]);

        return $response->json() ?? ['error' => 'Invalid response'];
    }

    public function sendBulkMessages(string $sessionId, array $messages): array
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/{$sessionId}/messages/send/bulk", $messages);

        return $response->json() ?? ['error' => 'Invalid response'];
    }

    public function formatPhoneNumber(string $number): string
    {
        $number = preg_replace('/[^0-9]/', '', $number);

        if (str_starts_with($number, '0')) {
            $number = config('whatsapp.regional_code') . substr($number, 1);
        }

        return $number;
    }

    public function toJid(string $phoneNumber): string
    {
        return $this->formatPhoneNumber($phoneNumber) . '@s.whatsapp.net';
    }
}
