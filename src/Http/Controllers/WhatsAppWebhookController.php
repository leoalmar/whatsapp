<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Http\Controllers;

use LeoAlmar\WhatsApp\Services\WhatsAppApiService;
use LeoAlmar\WhatsApp\Models\WhatsAppWebhook;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppMessageRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function __construct(
        private WhatsAppApiService $whatsappApi,
        private WhatsAppMessageRepositoryInterface $messageRepository
    ) {}

    /**
     * Handle WhatsApp webhook verification and events
     */
    public function handle(Request $request): Response
    {
        // Handle webhook verification
        if ($request->has('hub_challenge')) {
            return $this->verifyWebhook($request);
        }

        // Handle webhook events
        return $this->processWebhook($request);
    }

    /**
     * Verify webhook during setup
     */
    private function verifyWebhook(Request $request): Response
    {
        $verifyToken = config('whatsapp.webhook_verify_token');
        $hubVerifyToken = $request->input('hub.verify_token');
        $hubChallenge = $request->input('hub.challenge');

        if ($verifyToken && $hubVerifyToken === $verifyToken) {
            Log::info('WhatsApp webhook verification successful');
            return response($hubChallenge, 200);
        }

        Log::warning('WhatsApp webhook verification failed', [
            'expected_token' => $verifyToken ? '[CONFIGURED]' : '[NOT_CONFIGURED]',
            'received_token' => $hubVerifyToken,
        ]);

        return response('Forbidden', 403);
    }

    /**
     * Process webhook events
     */
    private function processWebhook(Request $request): Response
    {
        // Verify signature if secret is configured
        $signature = $request->header('X-Hub-Signature-256');
        if (!$this->whatsappApi->verifyWebhookSignature($request->getContent(), $signature)) {
            Log::warning('WhatsApp webhook signature verification failed');
            return response('Forbidden', 403);
        }

        $payload = $request->json()->all();
        
        // Log webhook for debugging
        $webhookId = $payload['entry'][0]['id'] ?? uniqid();
        
        try {
            // Store webhook record
            $webhook = WhatsAppWebhook::create([
                'webhook_id' => $webhookId,
                'event_type' => $this->determineEventType($payload),
                'payload' => $payload,
                'processed' => false,
            ]);

            // Process webhook events
            $this->processWebhookEvents($payload);
            
            // Mark as processed
            $webhook->markAsProcessed();
            
            Log::info('WhatsApp webhook processed successfully', [
                'webhook_id' => $webhookId,
                'event_type' => $webhook->event_type,
            ]);

        } catch (\Exception $e) {
            Log::error('WhatsApp webhook processing failed', [
                'webhook_id' => $webhookId,
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);

            if (isset($webhook)) {
                $webhook->markAsFailed($e->getMessage());
            }
        }

        return response('OK', 200);
    }

    /**
     * Process webhook events
     */
    private function processWebhookEvents(array $payload): void
    {
        if (!isset($payload['entry'])) {
            return;
        }

        foreach ($payload['entry'] as $entry) {
            if (!isset($entry['changes'])) {
                continue;
            }

            foreach ($entry['changes'] as $change) {
                $value = $change['value'] ?? [];

                // Process message status updates
                if (isset($value['statuses'])) {
                    foreach ($value['statuses'] as $status) {
                        $this->processStatusUpdate($status);
                    }
                }

                // Process incoming messages
                if (isset($value['messages'])) {
                    foreach ($value['messages'] as $message) {
                        $this->processIncomingMessage($message);
                    }
                }
            }
        }
    }

    /**
     * Process message status update
     */
    private function processStatusUpdate(array $status): void
    {
        $messageId = $status['id'];
        $statusType = $status['status'];

        $message = $this->messageRepository->findByWhatsappMessageId($messageId);
        
        if (!$message) {
            Log::info('Status update for unknown message', [
                'whatsapp_message_id' => $messageId,
                'status' => $statusType,
            ]);
            return;
        }

        // Update message status
        match($statusType) {
            'sent' => $this->messageRepository->markAsSent($message->id, $messageId),
            'delivered' => $this->messageRepository->markAsDelivered($message->id),
            'read' => $this->messageRepository->markAsRead($message->id),
            'failed' => $this->messageRepository->markAsFailed(
                $message->id, 
                $status['errors'][0]['title'] ?? 'Unknown error'
            ),
            default => null,
        };

        Log::info('Message status updated', [
            'message_id' => $message->id,
            'whatsapp_message_id' => $messageId,
            'status' => $statusType,
        ]);
    }

    /**
     * Process incoming message
     */
    private function processIncomingMessage(array $message): void
    {
        $messageType = $message['type'];
        $fromPhone = $message['from'];
        $messageId = $message['id'];

        Log::info('Incoming WhatsApp message', [
            'message_id' => $messageId,
            'from' => $fromPhone,
            'type' => $messageType,
        ]);

        // Handle different message types
        match($messageType) {
            'text' => $this->handleTextMessage($message),
            'interactive' => $this->handleInteractiveMessage($message),
            'button' => $this->handleButtonMessage($message),
            'image', 'video', 'document', 'audio' => $this->handleMediaMessage($message),
            default => Log::info('Unhandled message type', ['type' => $messageType]),
        };
    }

    /**
     * Handle incoming text message
     */
    private function handleTextMessage(array $message): void
    {
        $text = $message['text']['body'];
        $fromPhone = $message['from'];

        Log::info('Received text message', [
            'from' => $fromPhone,
            'text' => $text,
        ]);

        // Add your custom text message handling logic here
        // Example: Check for keywords, trigger automated responses, etc.
    }

    /**
     * Handle interactive message response
     */
    private function handleInteractiveMessage(array $message): void
    {
        $interactive = $message['interactive'];
        $fromPhone = $message['from'];

        if (isset($interactive['button_reply'])) {
            $buttonId = $interactive['button_reply']['id'];
            $buttonTitle = $interactive['button_reply']['title'];

            Log::info('Received button reply', [
                'from' => $fromPhone,
                'button_id' => $buttonId,
                'button_title' => $buttonTitle,
            ]);

            // Add your custom button handling logic here
        }

        if (isset($interactive['list_reply'])) {
            $listId = $interactive['list_reply']['id'];
            $listTitle = $interactive['list_reply']['title'];

            Log::info('Received list reply', [
                'from' => $fromPhone,
                'list_id' => $listId,
                'list_title' => $listTitle,
            ]);

            // Add your custom list handling logic here
        }
    }

    /**
     * Handle button message
     */
    private function handleButtonMessage(array $message): void
    {
        // Handle legacy button format
        $this->handleInteractiveMessage($message);
    }

    /**
     * Handle media message
     */
    private function handleMediaMessage(array $message): void
    {
        $messageType = $message['type'];
        $fromPhone = $message['from'];
        $mediaData = $message[$messageType] ?? [];

        Log::info('Received media message', [
            'from' => $fromPhone,
            'type' => $messageType,
            'media_id' => $mediaData['id'] ?? null,
            'caption' => $mediaData['caption'] ?? null,
        ]);

        // Add your custom media handling logic here
        // Example: Download and store media files
    }

    /**
     * Determine event type from payload
     */
    private function determineEventType(array $payload): string
    {
        $value = $payload['entry'][0]['changes'][0]['value'] ?? [];

        if (isset($value['statuses'])) {
            return 'message_status_update';
        }

        if (isset($value['messages'])) {
            return 'incoming_message';
        }

        return 'unknown';
    }
}