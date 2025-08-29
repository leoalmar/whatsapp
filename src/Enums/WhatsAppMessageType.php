<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Enums;

enum WhatsAppMessageType: string
{
    case TEXT = 'text';
    case TEMPLATE = 'template';
    case INTERACTIVE = 'interactive';
    case IMAGE = 'image';
    case VIDEO = 'video';
    case DOCUMENT = 'document';
    case AUDIO = 'audio';
    case LOCATION = 'location';
    case CONTACT = 'contact';

    public function label(): string
    {
        return match($this) {
            self::TEXT => 'Texto',
            self::TEMPLATE => 'Template',
            self::INTERACTIVE => 'Interativo',
            self::IMAGE => 'Imagem',
            self::VIDEO => 'Vídeo',
            self::DOCUMENT => 'Documento',
            self::AUDIO => 'Áudio',
            self::LOCATION => 'Localização',
            self::CONTACT => 'Contato',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::TEXT => 'message-circle',
            self::TEMPLATE => 'template',
            self::INTERACTIVE => 'mouse-pointer',
            self::IMAGE => 'image',
            self::VIDEO => 'video',
            self::DOCUMENT => 'file-text',
            self::AUDIO => 'mic',
            self::LOCATION => 'map-pin',
            self::CONTACT => 'user',
        };
    }
}