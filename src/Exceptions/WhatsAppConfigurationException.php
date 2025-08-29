<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Exceptions;

class WhatsAppConfigurationException extends WhatsAppException
{
    public static function missingAccessToken(): self
    {
        return new self('WhatsApp access token is not configured. Please set WHATSAPP_ACCESS_TOKEN in your .env file.');
    }
    
    public static function missingPhoneNumberId(): self
    {
        return new self('WhatsApp phone number ID is not configured. Please set WHATSAPP_FROM_PHONE_NUMBER_ID in your .env file.');
    }
    
    public static function missingBusinessAccountId(): self
    {
        return new self('WhatsApp business account ID is not configured. Please set WHATSAPP_BUSINESS_ACCOUNT_ID in your .env file.');
    }
    
    public static function missingWebhookToken(): self
    {
        return new self('WhatsApp webhook verify token is not configured. Please set WHATSAPP_WEBHOOK_VERIFY_TOKEN in your .env file.');
    }
}