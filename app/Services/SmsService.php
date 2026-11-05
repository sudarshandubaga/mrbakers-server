<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send OTP via BSNL SMS API.
     *
     * @param string $phone
     * @param string|int $otp
     * @return array
     */
    public static function sendOtp(string $phone, $otp): array
    {
        $apiKey = config('services.bsnl.api_key', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJodHRwOi8vc2NoZW1hcy54bWxzb2FwLm9yZy93cy8yMDA1LzA1L2lkZW50aXR5L2NsYWltcy9uYW1lIjoiMTE0MzYgMSIsIm5iZiI6MTc4NjY4ODk1NiwiZXhwIjoxODE4MjI0OTU2LCJpc3MiOiJodHRwczovL2J1bGtzbXMuYnNubC5pbjo1MDEwIiwiYXVkIjoiMTE0MzYgMSJ9.om5pv642FQBAfLHb4TX_m7PeXlljyXwGan8ILauyOFE');
        $url = config('services.bsnl.url', 'https://bulksms.bsnl.in:5010/api/Send_SMS');
        $header = config('services.bsnl.header', 'INFGRM');
        $entityId = config('services.bsnl.entity_id', '1401445800000080565');
        $contentTemplateId = config('services.bsnl.content_template_id', '1477178660272275395');

        // Sanitize phone to 10 digits
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) > 10) {
            $cleanPhone = substr($cleanPhone, -10);
        }

        $smsPayload = [
            'Header' => $header,
            'Target' => $cleanPhone,
            'Is_Unicode' => '0',
            'Is_Flash' => '0',
            'Message_Type' => 'SI',
            'Entity_Id' => $entityId,
            'Content_Template_Id' => $contentTemplateId,
            'Consent_Template_Id' => '',
            'Template_Keys_and_Values' => [
                [
                    'Key' => 'var',
                    'Value' => (string) $otp,
                ],
            ],
        ];

        try {
            $response = Http::withoutVerifying()
                ->withOptions([
                    'connect_timeout' => 8,
                    'timeout' => 15,
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ],
                ])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => "Bearer {$apiKey}",
                ])
                ->post($url, $smsPayload);

            Log::info('BSNL SMS API sent:', [
                'target' => $cleanPhone,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error('BSNL SMS API exception: ' . $e->getMessage(), [
                'target' => $cleanPhone,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}

