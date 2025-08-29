<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Repositories;

use LeoAlmar\WhatsApp\Models\WhatsAppTemplate;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppTemplateRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class WhatsAppTemplateRepository implements WhatsAppTemplateRepositoryInterface
{
    public function create(array $data): WhatsAppTemplate
    {
        return WhatsAppTemplate::create($data);
    }
    
    public function update(int $id, array $data): WhatsAppTemplate
    {
        $template = WhatsAppTemplate::findOrFail($id);
        $template->update($data);
        
        return $template->fresh();
    }
    
    public function find(int $id): ?WhatsAppTemplate
    {
        return WhatsAppTemplate::find($id);
    }
    
    public function findByName(string $name): ?WhatsAppTemplate
    {
        return WhatsAppTemplate::where('name', $name)->first();
    }
    
    public function getApproved(): Collection
    {
        return WhatsAppTemplate::approved()->active()->get();
    }
    
    public function getByCategory(string $category): Collection
    {
        return WhatsAppTemplate::byCategory($category)->active()->get();
    }
    
    public function getByLanguage(string $language): Collection
    {
        return WhatsAppTemplate::byLanguage($language)->active()->get();
    }
    
    public function getActive(): Collection
    {
        return WhatsAppTemplate::active()->get();
    }
    
    public function delete(int $id): bool
    {
        $template = WhatsAppTemplate::find($id);
        
        if (!$template) {
            return false;
        }
        
        return $template->delete();
    }
    
    public function all(): Collection
    {
        return WhatsAppTemplate::all();
    }
}