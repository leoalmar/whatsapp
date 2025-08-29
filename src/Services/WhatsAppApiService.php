<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Services;

use LeoAlmar\WhatsApp\Exceptions\WhatsAppApiException;
use LeoAlmar\WhatsApp\Exceptions\WhatsAppConfigurationException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class WhatsAppApiService
{
    public function __construct()
    {
        // Config values will be loaded when needed
    }

    /**
     * Send template message
     */
    public function sendTemplate(string $to, string $templateName, string $languageCode = 'pt_BR', array $components = []): array
    {
        $phoneNumberId = $this->getPhoneNumberId();
        if (empty($phoneNumberId)) {
            throw WhatsAppConfigurationException::missingPhoneNumberId();
        }

        $url = $this->getApiUrl().$phoneNumberId.'/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => [
                    'code' => $languageCode,
                ],
            ],
        ];

        if (! empty($components)) {
            $payload['template']['components'] = $components;
        }

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, 'template');
    }

    /**
     * Send text message
     */
    public function sendText(string $to, string $message, bool $previewUrl = false): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => 'text',
            'text' => [
                'body' => $message,
                'preview_url' => $previewUrl,
            ],
        ];

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, 'text');
    }

    /**
     * Send interactive message with buttons
     */
    public function sendInteractiveButtons(string $to, array $interactive): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => 'interactive',
            'interactive' => $interactive,
        ];

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, 'interactive');
    }

    /**
     * Send interactive list message
     */
    public function sendInteractiveList(string $to, string $header, string $body, string $footer, string $buttonText, array $sections): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $interactive = [
            'type' => 'list',
            'header' => ['type' => 'text', 'text' => $header],
            'body' => ['text' => $body],
            'footer' => ['text' => $footer],
            'action' => [
                'button' => $buttonText,
                'sections' => $sections,
            ],
        ];

        return $this->sendInteractiveButtons($to, $interactive);
    }

    /**
     * Send media message (image, video, document, audio)
     */
    public function sendMedia(string $to, string $type, string $mediaUrl, ?string $caption = null, ?string $filename = null): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $mediaTypes = ['image', 'video', 'document', 'audio'];
        if (! in_array($type, $mediaTypes)) {
            throw WhatsAppApiException::invalidResponse('media', 'Invalid media type. Must be one of: '.implode(', ', $mediaTypes));
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => $type,
            $type => [
                'link' => $mediaUrl,
            ],
        ];

        if ($caption && in_array($type, ['image', 'video', 'document'])) {
            $payload[$type]['caption'] = $caption;
        }

        if ($filename && $type === 'document') {
            $payload[$type]['filename'] = $filename;
        }

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, $type);
    }

    /**
     * Send location message
     */
    public function sendLocation(string $to, float $latitude, float $longitude, ?string $name = null, ?string $address = null): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => 'location',
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ];

        if ($name) {
            $payload['location']['name'] = $name;
        }

        if ($address) {
            $payload['location']['address'] = $address;
        }

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, 'location');
    }

    /**
     * Send contact message
     */
    public function sendContact(string $to, array $contacts): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => 'contacts',
            'contacts' => $contacts,
        ];

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, 'contacts');
    }

    /**
     * Send reaction to a message
     */
    public function sendReaction(string $to, string $messageId, string $emoji): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->formatPhone($to),
            'type' => 'reaction',
            'reaction' => [
                'message_id' => $messageId,
                'emoji' => $emoji,
            ],
        ];

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, 'reaction');
    }

    /**
     * Mark message as read
     */
    public function markAsRead(string $messageId): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'status' => 'read',
            'message_id' => $messageId,
        ];

        $response = $this->client()->post($url, $payload);

        return $this->handleResponse($response, 'read_receipt');
    }

    /**
     * Create template
     */
    public function createTemplate(array $templateData): array
    {
        $url = $this->getApiUrl().$this->getBusinessAccountId().'/message_templates';

        $response = $this->client()->post($url, $templateData);

        return $this->handleResponse($response, 'create_template');
    }

    /**
     * Update template
     */
    public function updateTemplate(string $templateId, array $templateData): array
    {
        $url = $this->getApiUrl().$templateId;

        $response = $this->client()->post($url, $templateData);

        return $this->handleResponse($response, 'update_template');
    }

    /**
     * Delete template
     */
    public function deleteTemplate(string $templateName): array
    {
        $url = $this->getApiUrl().$this->getBusinessAccountId().'/message_templates';

        $response = $this->client()->delete($url, [
            'name' => $templateName,
        ]);

        return $this->handleResponse($response, 'delete_template');
    }

    /**
     * Get templates
     */
    public function getTemplates(?string $name = null, ?int $limit = 100): array
    {
        $url = $this->getApiUrl().$this->getBusinessAccountId().'/message_templates';

        $params = ['limit' => $limit];
        if ($name) {
            $params['name'] = $name;
        }

        $response = $this->client()->get($url, $params);

        return $this->handleResponse($response, 'get_templates');
    }

    /**
     * Get template by ID
     */
    public function getTemplate(string $templateId): array
    {
        $url = $this->getApiUrl().$templateId;

        $response = $this->client()->get($url);

        return $this->handleResponse($response, 'get_template');
    }

    /**
     * Get message status
     */
    public function getMessageStatus(string $messageId): array
    {
        $url = $this->getApiUrl().$messageId;

        $response = $this->client()->get($url);

        return $this->handleResponse($response, 'message_status');
    }

    /**
     * Get business profile
     */
    public function getBusinessProfile(): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/whatsapp_business_profile';

        $response = $this->client()->get($url, [
            'fields' => 'about,address,description,email,profile_picture_url,websites,vertical',
        ]);

        return $this->handleResponse($response, 'business_profile');
    }

    /**
     * Update business profile
     */
    public function updateBusinessProfile(array $profileData): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/whatsapp_business_profile';

        $response = $this->client()->post($url, $profileData);

        return $this->handleResponse($response, 'update_profile');
    }

    /**
     * Upload media
     */
    public function uploadMedia(string $filePath, string $mimeType): array
    {
        $url = $this->getApiUrl().$this->getPhoneNumberId().'/media';

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$this->getAccessToken(),
        ])
            ->attach('file', file_get_contents($filePath), basename($filePath))
            ->post($url, [
                'messaging_product' => 'whatsapp',
                'type' => $mimeType,
            ]);

        return $this->handleResponse($response, 'upload_media');
    }

    /**
     * Download media
     */
    public function downloadMedia(string $mediaId): array
    {
        $url = $this->getApiUrl().$mediaId;

        $response = $this->client()->get($url);

        if ($response->successful()) {
            $mediaUrl = $response->json('url');

            // Download the actual file
            $mediaResponse = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->getAccessToken(),
            ])->get($mediaUrl);

            if ($mediaResponse->successful()) {
                return [
                    'success' => true,
                    'content' => $mediaResponse->body(),
                    'headers' => $mediaResponse->headers(),
                ];
            }
        }

        return $this->handleResponse($response, 'download_media');
    }

    /**
     * Register webhook
     */
    public function registerWebhook(string $callbackUrl, string $verifyToken, array $fields = ['messages']): array
    {
        $url = $this->getApiUrl().$this->getBusinessAccountId().'/subscribed_apps';

        $response = $this->client()->post($url, [
            'subscribed_fields' => $fields,
        ]);

        return $this->handleResponse($response, 'register_webhook');
    }

    /**
     * Get webhook configuration
     */
    public function getWebhookConfig(): array
    {
        $url = $this->getApiUrl().$this->getBusinessAccountId().'/subscribed_apps';

        $response = $this->client()->get($url);

        return $this->handleResponse($response, 'webhook_config');
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        $secret = config('whatsapp.webhook_secret');

        if (empty($secret)) {
            return true; // No secret configured, skip verification
        }

        $expectedSignature = 'sha256='.hash_hmac('sha256', $payload, $secret);

        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Get API URL
     */
    private function getApiUrl(): string
    {
        return mb_rtrim(config('whatsapp.api_uri', 'https://graph.facebook.com/v22.0/'), '/').'/';
    }

    /**
     * Get Phone Number ID
     */
    private function getPhoneNumberId(): string
    {
        return config('whatsapp.from_phone_number_id', '');
    }

    /**
     * Get Business Account ID
     */
    private function getBusinessAccountId(): string
    {
        return config('whatsapp.whatsapp_business_account_id', '');
    }

    /**
     * Get Access Token
     */
    private function getAccessToken(): string
    {
        return config('whatsapp.access_token', '');
    }

    /**
     * Get timeout
     */
    private function getTimeout(): int
    {
        return config('whatsapp.timeout', 30);
    }

    /**
     * Get retry times
     */
    private function getRetryTimes(): int
    {
        return config('whatsapp.retry_times', 3);
    }

    /**
     * Get HTTP client with default headers
     */
    private function client(): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer '.$this->getAccessToken(),
            'Content-Type' => 'application/json',
        ])
            ->timeout($this->getTimeout())
            ->retry($this->getRetryTimes(), 100);
    }

    /**
     * Format phone number
     */
    private function formatPhone(string $phone): string
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/\D/', '', $phone);

        // Add Brazil country code if not present
        if (! str_starts_with($phone, '55')) {
            $phone = '55'.$phone;
        }

        return $phone;
    }

    /**
     * Handle API response
     */
    private function handleResponse(Response $response, string $type): array
    {
        $data = $response->json();

        if ($response->successful()) {
            Log::info("WhatsApp API {$type} success", [
                'response' => $data,
                'status' => $response->status(),
            ]);

            return [
                'success' => true,
                'data' => $data,
                'status' => $response->status(),
            ];
        }

        Log::error("WhatsApp API {$type} failed", [
            'response' => $data,
            'status' => $response->status(),
        ]);

        throw WhatsAppApiException::fromResponse(
            $data['error']['message'] ?? 'WhatsApp API error',
            $response->status(),
            $data
        );
    }
}