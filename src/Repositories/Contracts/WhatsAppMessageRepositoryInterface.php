<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Repositories\Contracts;

use LeoAlmar\WhatsApp\Models\WhatsAppMessage;
use LeoAlmar\WhatsApp\Enums\WhatsAppMessageStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface WhatsAppMessageRepositoryInterface
{
    public function create(array $data): WhatsAppMessage;
    
    public function update(int $id, array $data): WhatsAppMessage;
    
    public function find(int $id): ?WhatsAppMessage;
    
    public function findByWhatsappMessageId(string $whatsappMessageId): ?WhatsAppMessage;
    
    public function markAsSent(int $messageId, string $whatsappMessageId): void;
    
    public function markAsDelivered(int $messageId): void;
    
    public function markAsRead(int $messageId): void;
    
    public function markAsFailed(int $messageId, string $errorMessage): void;
    
    public function getByPhone(string $phone, int $perPage = 15): LengthAwarePaginator;
    
    public function getByStatus(WhatsAppMessageStatus $status): Collection;
    
    public function getFailedMessages(): Collection;
    
    public function getRecentMessages(int $limit = 50): Collection;
    
    public function getStats(): array;
    
    public function delete(int $id): bool;
}