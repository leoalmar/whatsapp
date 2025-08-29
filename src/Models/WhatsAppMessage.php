<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Models;

use LeoAlmar\WhatsApp\Enums\WhatsAppMessageStatus;
use LeoAlmar\WhatsApp\Enums\WhatsAppMessageType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppMessage extends Model
{
    use HasFactory;

    protected $table = 'whatsapp_messages';

    protected $fillable = [
        'recipient_phone',
        'type',
        'content',
        'template_name',
        'template_data',
        'status',
        'whatsapp_message_id',
        'error_message',
        'sent_at',
        'delivered_at',
        'read_at',
        'failed_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'type' => WhatsAppMessageType::class,
            'status' => WhatsAppMessageStatus::class,
            'template_data' => 'array',
            'metadata' => 'array',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'read_at' => 'datetime',
            'failed_at' => 'datetime',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(WhatsAppTemplate::class, 'template_name', 'name');
    }

    public function markAsSent(string $whatsappMessageId): void
    {
        $this->update([
            'status' => WhatsAppMessageStatus::SENT,
            'whatsapp_message_id' => $whatsappMessageId,
            'sent_at' => now(),
            'error_message' => null,
        ]);
    }

    public function markAsDelivered(): void
    {
        $this->update([
            'status' => WhatsAppMessageStatus::DELIVERED,
            'delivered_at' => now(),
        ]);
    }

    public function markAsRead(): void
    {
        $this->update([
            'status' => WhatsAppMessageStatus::READ,
            'read_at' => now(),
        ]);
    }

    public function markAsFailed(string $errorMessage): void
    {
        $this->update([
            'status' => WhatsAppMessageStatus::FAILED,
            'error_message' => $errorMessage,
            'failed_at' => now(),
        ]);
    }

    public function scopeByStatus($query, WhatsAppMessageStatus $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByType($query, WhatsAppMessageType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByPhone($query, string $phone)
    {
        return $query->where('recipient_phone', $phone);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', WhatsAppMessageStatus::FAILED);
    }

    public function scopeSuccessful($query)
    {
        return $query->whereIn('status', [
            WhatsAppMessageStatus::SENT,
            WhatsAppMessageStatus::DELIVERED,
            WhatsAppMessageStatus::READ,
        ]);
    }
}