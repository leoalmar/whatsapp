<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Repositories\Contracts;

use LeoAlmar\WhatsApp\Models\WhatsAppTemplate;
use Illuminate\Database\Eloquent\Collection;

interface WhatsAppTemplateRepositoryInterface
{
    public function create(array $data): WhatsAppTemplate;
    
    public function update(int $id, array $data): WhatsAppTemplate;
    
    public function find(int $id): ?WhatsAppTemplate;
    
    public function findByName(string $name): ?WhatsAppTemplate;
    
    public function getApproved(): Collection;
    
    public function getByCategory(string $category): Collection;
    
    public function getByLanguage(string $language): Collection;
    
    public function getActive(): Collection;
    
    public function delete(int $id): bool;
    
    public function all(): Collection;
}