<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; // Import Log facade

class OnfonSmsService
{
    protected $baseUrl = 'https://api.onfonmedia.co.ke/v1/sms/SendBulkSMS';
    protected $senderId;
    protected $apiKey;
    protected $clientId;

    public function __construct()
    {
        // Use the new environment variable names
        $this->apiKey = env('ONFON_API_KEY');
        $this->clientId = env('ONFON_CLIENT_ID');
        $this->senderId = env('ONFON_SENDER_ID');

        // Basic validation to ensure credentials are set
        if (empty($this->apiKey) || empty($this->clientId) || empty($this->senderId)) {
            Log::error('Onfon SMS credentials are not set in .env file.');
            // You might want to throw an exception here or handle this more gracefully
        }
    }

    /**
     * Send a single SMS.
     *
     * @param string $number The recipient's mobile number.
     * @param string $message The SMS message content.
     * @return array The API response.
     */
    public function sendSms(string $number, string $message): array
    {
        return $this->sendBulkSms([
            ['Number' => $number, 'Text' => $message]
        ]);
    }

    /**
     * Send multiple SMS messages.
     *
     * @param array $messages An array of message objects, e.g., [['Number' => '...', 'Text' => '...']]
     * @return array The API response.
     */
    public function sendBulkSms(array $messages): array
    {
        try {
            $payload = [
                "SenderId" => $this->senderId,
                "IsUnicode" => false, // Set to true if you need unicode characters
                "IsFlash" => false,   // Set to true for flash SMS
                "MessageParameters" => $messages,
                "ApiKey" => $this->apiKey,
                "ClientId" => $this->clientId,
            ];

            // AccessKey header: Onfon's documentation for SendBulkSMS doesn't explicitly list AccessKey as a required header for the JSON payload.
            // It's more commonly used in other endpoints or as an alternative authentication method.
            // Based on their documentation for SendBulkSMS, ApiKey and ClientId are part of the JSON body.
            // If you encounter authentication issues, double-check Onfon's latest API documentation or contact their support
            // to confirm if 'AccessKey' is also required as a separate HTTP header for this specific endpoint.
            // For now, we'll remove it from headers as it's not in your specified env vars.
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                // 'AccessKey' => 'YOUR_ACCESS_KEY_IF_NEEDED', // Uncomment and set if explicitly required in headers
            ])->post($this->baseUrl, $payload);

            // Log the full request and response for debugging
            Log::info('Onfon SMS Request Payload:', $payload);
            Log::info('Onfon SMS Response:', $response->json());

            return $response->json(); // Returns the decoded JSON response
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Onfon SMS sending failed: ' . $e->getMessage(), [
                'numbers' => array_column($messages, 'Number'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return ['error' => 'Failed to send SMS: ' . $e->getMessage()];
        }
    }

    /**
     * Check Onfon Media account balance.
     * Note: The balance check endpoint might require ApiKey and ClientId as query parameters or in headers,
     * depending on Onfon Media's specific API design for that endpoint.
     * Based on common patterns, they are usually query parameters for GET requests.
     *
     * @return array The API response.
     */
    public function checkBalance(): array
    {
        try {
            $balanceUrl = 'https://api.onfonmedia.co.ke/v1/sms/Balance';

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                // 'AccessKey' => 'YOUR_ACCESS_KEY_IF_NEEDED', // Uncomment if explicitly required
            ])->get($balanceUrl, [
                'ApiKey' => $this->apiKey,
                'ClientId' => $this->clientId,
            ]);

            Log::info('Onfon SMS Balance Request Params:', ['ApiKey' => $this->apiKey, 'ClientId' => $this->clientId]);
            Log::info('Onfon SMS Balance Response:', $response->json());

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Onfon SMS balance check failed: ' . $e->getMessage());
            return ['error' => 'Failed to check balance: ' . $e->getMessage()];
        }
    }
}