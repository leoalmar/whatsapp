<?php

declare(strict_types=1);

/**
 * WhatsApp Package - Basic Usage Examples
 * 
 * This file demonstrates how to use the main features of the WhatsApp package.
 */

use LeoAlmar\WhatsApp\Services\WhatsAppApiService;
use LeoAlmar\WhatsApp\Models\WhatsAppTemplate;
use LeoAlmar\WhatsApp\Models\WhatsAppMessage;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppTemplateRepositoryInterface;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppMessageRepositoryInterface;

class WhatsAppExamples
{
    public function __construct(
        private WhatsAppApiService $whatsappApi,
        private WhatsAppTemplateRepositoryInterface $templateRepo,
        private WhatsAppMessageRepositoryInterface $messageRepo
    ) {}

    /**
     * Send a simple text message
     */
    public function sendTextMessage(): void
    {
        try {
            $response = $this->whatsappApi->sendText(
                to: '5511999999999',
                message: 'Hello! This is a test message from our Laravel application.'
            );

            if ($response['success']) {
                echo "✅ Message sent successfully!\n";
                echo "Message ID: " . $response['data']['messages'][0]['id'] . "\n";
            }
        } catch (\Exception $e) {
            echo "❌ Failed to send message: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Send a template message
     */
    public function sendTemplateMessage(): void
    {
        try {
            $response = $this->whatsappApi->sendTemplate(
                to: '5511999999999',
                templateName: 'hello_world',
                languageCode: 'en_US'
            );

            if ($response['success']) {
                echo "✅ Template message sent successfully!\n";
            }
        } catch (\Exception $e) {
            echo "❌ Failed to send template: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Send template with parameters
     */
    public function sendTemplateWithParams(): void
    {
        try {
            $response = $this->whatsappApi->sendTemplate(
                to: '5511999999999',
                templateName: 'welcome_user',
                languageCode: 'pt_BR',
                components: [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => 'João Silva'],
                            ['type' => 'text', 'text' => 'Premium']
                        ]
                    ]
                ]
            );

            if ($response['success']) {
                echo "✅ Personalized template sent successfully!\n";
            }
        } catch (\Exception $e) {
            echo "❌ Failed to send template: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Send interactive message with buttons
     */
    public function sendInteractiveButtons(): void
    {
        $interactive = [
            'type' => 'button',
            'body' => [
                'text' => 'How can we help you today?'
            ],
            'action' => [
                'buttons' => [
                    [
                        'type' => 'reply',
                        'reply' => ['id' => 'support', 'title' => '🆘 Support']
                    ],
                    [
                        'type' => 'reply',
                        'reply' => ['id' => 'sales', 'title' => '💼 Sales']
                    ],
                    [
                        'type' => 'reply',
                        'reply' => ['id' => 'info', 'title' => 'ℹ️ Information']
                    ]
                ]
            ]
        ];

        try {
            $response = $this->whatsappApi->sendInteractiveButtons(
                to: '5511999999999',
                interactive: $interactive
            );

            if ($response['success']) {
                echo "✅ Interactive message sent successfully!\n";
            }
        } catch (\Exception $e) {
            echo "❌ Failed to send interactive message: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Send media message
     */
    public function sendImage(): void
    {
        try {
            $response = $this->whatsappApi->sendMedia(
                to: '5511999999999',
                type: 'image',
                mediaUrl: 'https://picsum.photos/800/600',
                caption: 'Here is a beautiful random image! 📸'
            );

            if ($response['success']) {
                echo "✅ Image sent successfully!\n";
            }
        } catch (\Exception $e) {
            echo "❌ Failed to send image: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Create a new template
     */
    public function createTemplate(): void
    {
        try {
            $template = $this->templateRepo->create([
                'name' => 'order_confirmation',
                'category' => 'UTILITY',
                'language' => 'pt_BR',
                'components' => [
                    [
                        'type' => 'HEADER',
                        'format' => 'TEXT',
                        'text' => 'Pedido Confirmado! 🎉'
                    ],
                    [
                        'type' => 'BODY',
                        'text' => 'Olá {{1}}, seu pedido #{{2}} foi confirmado e será entregue em {{3}} dias úteis.'
                    ],
                    [
                        'type' => 'FOOTER',
                        'text' => 'Obrigado por comprar conosco!'
                    ]
                ]
            ]);

            echo "✅ Template created with ID: " . $template->id . "\n";
        } catch (\Exception $e) {
            echo "❌ Failed to create template: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Get message statistics
     */
    public function getMessageStats(): void
    {
        $stats = $this->messageRepo->getStats();

        echo "📊 Message Statistics:\n";
        echo "  Total messages: " . $stats['total'] . "\n";
        echo "  Sent: " . $stats['sent'] . "\n";
        echo "  Delivered: " . $stats['delivered'] . "\n";
        echo "  Read: " . $stats['read'] . "\n";
        echo "  Failed: " . $stats['failed'] . "\n";
        echo "  Pending: " . $stats['pending'] . "\n";
    }

    /**
     * Get approved templates
     */
    public function listApprovedTemplates(): void
    {
        $templates = $this->templateRepo->getApproved();

        echo "📝 Approved Templates:\n";
        foreach ($templates as $template) {
            echo "  - {$template->name} ({$template->language})\n";
        }
    }

    /**
     * Get recent messages
     */
    public function getRecentMessages(): void
    {
        $messages = $this->messageRepo->getRecentMessages(10);

        echo "📱 Recent Messages:\n";
        foreach ($messages as $message) {
            echo "  - To: {$message->recipient_phone}, Status: {$message->status->value}, Type: {$message->type->value}\n";
        }
    }

    /**
     * Handle webhook verification
     */
    public function verifyWebhook(string $hubChallenge, string $hubVerifyToken): string
    {
        $configuredToken = config('whatsapp.webhook_verify_token');
        
        if ($hubVerifyToken === $configuredToken) {
            echo "✅ Webhook verification successful!\n";
            return $hubChallenge;
        }
        
        throw new \Exception('Webhook verification failed');
    }

    /**
     * Business profile management
     */
    public function updateBusinessProfile(): void
    {
        try {
            $response = $this->whatsappApi->updateBusinessProfile([
                'about' => 'We are a leading technology company providing innovative solutions.',
                'description' => 'Your trusted partner for digital transformation.',
                'vertical' => 'TECHNOLOGY',
                'websites' => ['https://example.com'],
            ]);

            if ($response['success']) {
                echo "✅ Business profile updated successfully!\n";
            }
        } catch (\Exception $e) {
            echo "❌ Failed to update business profile: " . $e->getMessage() . "\n";
        }
    }
}

// Usage examples in a real application:

/*
// In a Service Provider or Controller:

$examples = app(WhatsAppExamples::class);

// Send messages
$examples->sendTextMessage();
$examples->sendTemplateMessage();
$examples->sendInteractiveButtons();

// Manage templates
$examples->createTemplate();
$examples->listApprovedTemplates();

// Get statistics
$examples->getMessageStats();
$examples->getRecentMessages();

// In a Webhook Controller:
public function handleWebhook(Request $request)
{
    $examples = app(WhatsAppExamples::class);
    
    // Verify webhook
    if ($request->has('hub_challenge')) {
        return response($examples->verifyWebhook(
            $request->hub_challenge,
            $request->hub_verify_token
        ));
    }
    
    // Process webhook events here...
    return response('OK');
}
*/