<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Models;

use LeoAlmar\WhatsApp\Enums\WhatsAppTemplateStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplate extends Model
{
    use HasFactory;

    protected $table = 'whatsapp_templates';

    protected $fillable = [
        'name',
        'whatsapp_template_id',
        'category',
        'language',
        'components',
        'status',
        'rejection_reason',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'components' => 'array',
            'status' => WhatsAppTemplateStatus::class,
            'is_active' => 'boolean',
        ];
    }

    public function markAsApproved(): void
    {
        $this->update([
            'status' => WhatsAppTemplateStatus::APPROVED,
            'rejection_reason' => null,
        ]);
    }

    public function markAsRejected(string $reason): void
    {
        $this->update([
            'status' => WhatsAppTemplateStatus::REJECTED,
            'rejection_reason' => $reason,
        ]);
    }

    public function disable(): void
    {
        $this->update(['is_active' => false]);
    }

    public function enable(): void
    {
        $this->update(['is_active' => true]);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', WhatsAppTemplateStatus::APPROVED);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByLanguage($query, string $language)
    {
        return $query->where('language', $language);
    }
}