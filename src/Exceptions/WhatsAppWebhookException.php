<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Exceptions;

class WhatsAppWebhookException extends WhatsAppException
{
    public static function invalidSignature(): self
    {
        return new self('Invalid webhook signature.');
    }
    
    public static function invalidPayload(string $message = 'Invalid webhook payload'): self
    {
        return new self($message);
    }
    
    public static function processingFailed(string $error): self
    {
        return new self("Webhook processing failed: {$error}");
    }
}