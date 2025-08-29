<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Repositories;

use LeoAlmar\WhatsApp\Models\WhatsAppMessage;
use LeoAlmar\WhatsApp\Enums\WhatsAppMessageStatus;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppMessageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class WhatsAppMessageRepository implements WhatsAppMessageRepositoryInterface
{
    public function create(array $data): WhatsAppMessage
    {
        return WhatsAppMessage::create($data);
    }
    
    public function update(int $id, array $data): WhatsAppMessage
    {
        $message = WhatsAppMessage::findOrFail($id);
        $message->update($data);
        
        return $message->fresh();
    }
    
    public function find(int $id): ?WhatsAppMessage
    {
        return WhatsAppMessage::find($id);
    }
    
    public function findByWhatsappMessageId(string $whatsappMessageId): ?WhatsAppMessage
    {
        return WhatsAppMessage::where('whatsapp_message_id', $whatsappMessageId)->first();
    }
    
    public function markAsSent(int $messageId, string $whatsappMessageId): void
    {
        $message = WhatsAppMessage::find($messageId);
        if ($message) {
            $message->markAsSent($whatsappMessageId);
        }
    }
    
    public function markAsDelivered(int $messageId): void
    {
        $message = WhatsAppMessage::find($messageId);
        if ($message) {
            $message->markAsDelivered();
        }
    }
    
    public function markAsRead(int $messageId): void
    {
        $message = WhatsAppMessage::find($messageId);
        if ($message) {
            $message->markAsRead();
        }
    }
    
    public function markAsFailed(int $messageId, string $errorMessage): void
    {
        $message = WhatsAppMessage::find($messageId);
        if ($message) {
            $message->markAsFailed($errorMessage);
        }
    }
    
    public function getByPhone(string $phone, int $perPage = 15): LengthAwarePaginator
    {
        return WhatsAppMessage::byPhone($phone)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
    
    public function getByStatus(WhatsAppMessageStatus $status): Collection
    {
        return WhatsAppMessage::byStatus($status)->get();
    }
    
    public function getFailedMessages(): Collection
    {
        return WhatsAppMessage::failed()
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    public function getRecentMessages(int $limit = 50): Collection
    {
        return WhatsAppMessage::orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    public function getStats(): array
    {
        $total = WhatsAppMessage::count();
        
        return [
            'total' => $total,
            'sent' => WhatsAppMessage::byStatus(WhatsAppMessageStatus::SENT)->count(),
            'delivered' => WhatsAppMessage::byStatus(WhatsAppMessageStatus::DELIVERED)->count(),
            'read' => WhatsAppMessage::byStatus(WhatsAppMessageStatus::READ)->count(),
            'failed' => WhatsAppMessage::byStatus(WhatsAppMessageStatus::FAILED)->count(),
            'pending' => WhatsAppMessage::byStatus(WhatsAppMessageStatus::PENDING)->count(),
        ];
    }
    
    public function delete(int $id): bool
    {
        $message = WhatsAppMessage::find($id);
        
        if (!$message) {
            return false;
        }
        
        return $message->delete();
    }
}