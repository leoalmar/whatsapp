<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Exceptions;

class WhatsAppApiException extends WhatsAppException
{
    protected array $responseData;
    
    public function __construct(string $message, int $code = 0, array $responseData = [])
    {
        parent::__construct($message, $code);
        $this->responseData = $responseData;
    }
    
    public static function fromResponse(string $message, int $statusCode, array $responseData = []): self
    {
        return new self($message, $statusCode, $responseData);
    }
    
    public static function invalidResponse(string $type, string $message): self
    {
        return new self("Invalid {$type} response: {$message}");
    }
    
    public function getResponseData(): array
    {
        return $this->responseData;
    }
}