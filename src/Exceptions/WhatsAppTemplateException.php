<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Exceptions;

class WhatsAppTemplateException extends WhatsAppException
{
    public static function templateNotFound(string $templateName): self
    {
        return new self("Template '{$templateName}' not found.");
    }
    
    public static function templateNotApproved(string $templateName): self
    {
        return new self("Template '{$templateName}' is not approved for use.");
    }
    
    public static function invalidTemplateData(string $message): self
    {
        return new self("Invalid template data: {$message}");
    }
}