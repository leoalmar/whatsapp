<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Enums;

enum WhatsAppTemplateStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case DISABLED = 'disabled';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pendente',
            self::APPROVED => 'Aprovado',
            self::REJECTED => 'Rejeitado',
            self::DISABLED => 'Desativado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'warning',
            self::APPROVED => 'success',
            self::REJECTED => 'danger',
            self::DISABLED => 'secondary',
        };
    }

    public function isUsable(): bool
    {
        return $this === self::APPROVED;
    }
}