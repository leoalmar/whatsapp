<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Enums;

enum WhatsAppMessageStatus: string
{
    case PENDING = 'pending';
    case SENT = 'sent';
    case DELIVERED = 'delivered';
    case READ = 'read';
    case FAILED = 'failed';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pendente',
            self::SENT => 'Enviado',
            self::DELIVERED => 'Entregue',
            self::READ => 'Lido',
            self::FAILED => 'Falhou',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'warning',
            self::SENT => 'primary',
            self::DELIVERED => 'success',
            self::READ => 'info',
            self::FAILED => 'danger',
        };
    }
}