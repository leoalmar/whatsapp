# WhatsApp Business API Laravel Package

A comprehensive Laravel package for WhatsApp Business API integration with complete message management, template handling, webhook processing, and media support.

## Features

- ✅ **Complete Message Types Support**
  - Text messages
  - Template messages
  - Interactive messages (buttons, lists)
  - Media messages (image, video, document, audio)
  - Location messages
  - Contact messages
  - Reactions

- ✅ **Template Management**
  - Create, update, delete templates
  - Sync templates with WhatsApp API
  - Template status tracking
  - Multi-language support

- ✅ **Webhook Processing**
  - Message status updates
  - Incoming message handling
  - Signature verification
  - Event processing

- ✅ **Advanced Features**
  - Rate limiting
  - Automatic retry mechanism
  - Comprehensive logging
  - Media upload/download
  - Business profile management

## Installation

Install the package via Composer:

```bash
composer require leoalmar/whatsapp
```

Publish the configuration file and migrations:

```bash
php artisan vendor:publish --provider="LeoAlmar\WhatsApp\WhatsAppServiceProvider" --tag="whatsapp-config"
php artisan vendor:publish --provider="LeoAlmar\WhatsApp\WhatsAppServiceProvider" --tag="whatsapp-migrations"
```

Run the migrations:

```bash
php artisan migrate
```

## Configuration

Add the following environment variables to your `.env` file:

```env
WHATSAPP_ACCESS_TOKEN=your_access_token
WHATSAPP_BUSINESS_ACCOUNT_ID=your_business_account_id
WHATSAPP_FROM_PHONE_NUMBER_ID=your_phone_number_id
WHATSAPP_WEBHOOK_VERIFY_TOKEN=your_webhook_verify_token
WHATSAPP_WEBHOOK_SECRET=your_webhook_secret
```

## Usage

### Send Text Message

```php
use LeoAlmar\WhatsApp\Services\WhatsAppApiService;

$whatsapp = app(WhatsAppApiService::class);

$response = $whatsapp->sendText(
    to: '5511999999999',
    message: 'Hello from Laravel!'
);
```

### Send Template Message

```php
$response = $whatsapp->sendTemplate(
    to: '5511999999999',
    templateName: 'welcome_template',
    languageCode: 'pt_BR',
    components: [
        [
            'type' => 'body',
            'parameters' => [
                ['type' => 'text', 'text' => 'John Doe']
            ]
        ]
    ]
);
```

### Send Interactive Buttons

```php
$interactive = [
    'type' => 'button',
    'body' => ['text' => 'Choose an option:'],
    'action' => [
        'buttons' => [
            [
                'type' => 'reply',
                'reply' => ['id' => '1', 'title' => 'Option 1']
            ],
            [
                'type' => 'reply',
                'reply' => ['id' => '2', 'title' => 'Option 2']
            ]
        ]
    ]
];

$response = $whatsapp->sendInteractiveButtons('5511999999999', $interactive);
```

### Send Media

```php
$response = $whatsapp->sendMedia(
    to: '5511999999999',
    type: 'image',
    mediaUrl: 'https://example.com/image.jpg',
    caption: 'Check out this image!'
);
```

### Upload Media

```php
$response = $whatsapp->uploadMedia(
    filePath: '/path/to/file.jpg',
    mimeType: 'image/jpeg'
);
```

### Template Management

```php
use LeoAlmar\WhatsApp\Models\WhatsAppTemplate;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppTemplateRepositoryInterface;

$templateRepo = app(WhatsAppTemplateRepositoryInterface::class);

// Create template
$template = $templateRepo->create([
    'name' => 'welcome_message',
    'category' => 'MARKETING',
    'language' => 'pt_BR',
    'components' => [
        [
            'type' => 'BODY',
            'text' => 'Olá {{1}}, bem-vindo!'
        ]
    ]
]);

// Get approved templates
$approvedTemplates = $templateRepo->getApproved();
```

### Message Tracking

```php
use LeoAlmar\WhatsApp\Models\WhatsAppMessage;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppMessageRepositoryInterface;

$messageRepo = app(WhatsAppMessageRepositoryInterface::class);

// Get message stats
$stats = $messageRepo->getStats();

// Get failed messages
$failedMessages = $messageRepo->getFailedMessages();

// Get messages by phone
$messages = $messageRepo->getByPhone('5511999999999');
```

## Artisan Commands

### Sync Templates

Synchronize local templates with WhatsApp API:

```bash
# Sync existing templates
php artisan whatsapp:sync-templates

# Create new templates in WhatsApp API
php artisan whatsapp:sync-templates --create

# Dry run (no changes)
php artisan whatsapp:sync-templates --dry-run
```

## Webhook Setup

### 1. Configure Webhook URL

Set up your webhook URL in Meta Business Manager pointing to:
```
https://yourapp.com/webhooks/whatsapp
```

### 2. Handle Webhooks

Create a controller to handle webhooks:

```php
use LeoAlmar\WhatsApp\Services\WhatsAppApiService;
use Illuminate\Http\Request;

class WhatsAppWebhookController extends Controller
{
    public function __construct(
        private WhatsAppApiService $whatsappApi
    ) {}

    public function handle(Request $request)
    {
        // Verify webhook
        if ($request->has('hub_challenge')) {
            if ($request->hub_verify_token === config('whatsapp.webhook_verify_token')) {
                return response($request->hub_challenge);
            }
            return response('Forbidden', 403);
        }

        // Verify signature
        $signature = $request->header('X-Hub-Signature-256');
        if (!$this->whatsappApi->verifyWebhookSignature($request->getContent(), $signature)) {
            return response('Forbidden', 403);
        }

        // Process webhook
        $payload = $request->json()->all();
        // Handle status updates, incoming messages, etc.

        return response('OK');
    }
}
```

## Models

The package includes the following models:

- `WhatsAppMessage` - Tracks sent messages and their status
- `WhatsAppTemplate` - Manages message templates
- `WhatsAppWebhook` - Logs webhook events

## Repository Pattern

All data access is abstracted through repository interfaces:

- `WhatsAppMessageRepositoryInterface`
- `WhatsAppTemplateRepositoryInterface`

You can easily swap implementations or extend functionality by binding different implementations.

## Error Handling

The package includes comprehensive exception handling:

- `WhatsAppApiException` - API-related errors
- `WhatsAppConfigurationException` - Configuration errors
- `WhatsAppTemplateException` - Template-related errors
- `WhatsAppWebhookException` - Webhook processing errors

## Logging

All API calls and important events are logged using Laravel's logging system. Check your logs for detailed information about message delivery, API responses, and errors.

## Rate Limiting

The package respects WhatsApp's rate limits (80 messages/second by default) and includes automatic retry logic for failed requests.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).