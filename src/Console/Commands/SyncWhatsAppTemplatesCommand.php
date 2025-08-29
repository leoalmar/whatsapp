<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp\Console\Commands;

use LeoAlmar\WhatsApp\Enums\WhatsAppTemplateStatus;
use LeoAlmar\WhatsApp\Models\WhatsAppTemplate;
use LeoAlmar\WhatsApp\Services\WhatsAppApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncWhatsAppTemplatesCommand extends Command
{
    protected $signature = 'whatsapp:sync-templates 
                           {--create : Create templates in WhatsApp that don\'t exist yet}
                           {--dry-run : Run without making changes}';

    protected $description = 'Sync WhatsApp templates with WhatsApp Business API';

    public function handle(): int
    {
        $create = $this->option('create');
        $dryRun = $this->option('dry-run');

        $this->info('🔄 Syncing WhatsApp templates...');
        
        if ($dryRun) {
            $this->warn('🧪 DRY-RUN MODE ACTIVE - No changes will be made');
        }
        
        $this->newLine();

        try {
            $localTemplates = WhatsAppTemplate::all();
            
            if ($localTemplates->isEmpty()) {
                $this->warn('⚠️ No templates found in local database.');
                return Command::SUCCESS;
            }

            $this->info("📋 Found {$localTemplates->count()} local templates");
            $this->newLine();

            $synced = 0;
            $created = 0;
            $errors = 0;

            foreach ($localTemplates as $template) {
                $this->info("🔍 Processing template: {$template->name}");

                try {
                    if ($create && $template->status === WhatsAppTemplateStatus::PENDING) {
                        $result = $this->createTemplate($template, $dryRun);
                        if ($result) {
                            $created++;
                        }
                    } else {
                        $result = $this->syncTemplate($template, $dryRun);
                        if ($result) {
                            $synced++;
                        }
                    }
                } catch (\Exception $e) {
                    $this->error("   ❌ Error: {$e->getMessage()}");
                    $errors++;
                }

                $this->newLine();
            }

            $this->displaySummary($synced, $created, $errors, $dryRun);

            return $errors > 0 ? Command::FAILURE : Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Critical error in synchronization: {$e->getMessage()}");
            
            Log::error('WhatsApp templates sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }
    }

    private function createTemplate(WhatsAppTemplate $template, bool $dryRun): bool
    {
        $this->line("   🚀 Creating template in WhatsApp Business...");

        if ($dryRun) {
            $this->line("   🧪 [DRY RUN] Template would be created");
            return true;
        }

        try {
            $whatsappService = app(WhatsAppApiService::class);
            $response = $whatsappService->createTemplate([
                'name' => $template->name,
                'category' => $template->category,
                'language' => $template->language,
                'components' => $template->components,
            ]);
            
            if (isset($response['data']['id'])) {
                $this->line("   ✅ Template created successfully in WhatsApp Business");
                $this->line("   🆔 WhatsApp Template ID: {$response['data']['id']}");
                $this->line("   📋 Status: {$response['data']['status']}");
                
                $template->update([
                    'status' => WhatsAppTemplateStatus::PENDING,
                    'whatsapp_template_id' => $response['data']['id'],
                ]);
                
                Log::info('WhatsApp template created successfully', [
                    'template_name' => $template->name,
                    'template_id' => $template->id,
                    'whatsapp_template_id' => $response['data']['id'],
                    'response' => $response['data'],
                ]);
            } else {
                throw new \Exception('Invalid API response: ' . json_encode($response));
            }
        } catch (\Exception $e) {
            $this->error("   ❌ Error creating template: {$e->getMessage()}");
            
            Log::error('WhatsApp template creation failed', [
                'template_name' => $template->name,
                'template_id' => $template->id,
                'error' => $e->getMessage(),
            ]);
            
            return false;
        }

        return true;
    }

    private function syncTemplate(WhatsAppTemplate $template, bool $dryRun): bool
    {
        $this->line("   🔄 Syncing status...");

        if ($dryRun) {
            $this->line("   🧪 [DRY RUN] Status would be checked");
            return true;
        }

        try {
            $whatsappService = app(WhatsAppApiService::class);
            $response = $whatsappService->getTemplates($template->name);
            
            if (isset($response['data']['data']) && !empty($response['data']['data'])) {
                $templateData = $response['data']['data'][0];
                $apiStatus = $templateData['status'] ?? 'UNKNOWN';
                
                $newStatus = match(strtoupper($apiStatus)) {
                    'APPROVED' => WhatsAppTemplateStatus::APPROVED,
                    'PENDING' => WhatsAppTemplateStatus::PENDING,
                    'REJECTED' => WhatsAppTemplateStatus::REJECTED,
                    default => $template->status
                };
                
                $this->line("   📡 API Status: {$apiStatus}");
                
                if ($template->status !== $newStatus) {
                    $template->update(['status' => $newStatus]);
                    $this->line("   📝 Status updated in local database");
                } else {
                    $this->line("   ✓ Status is already up to date");
                }
                
                Log::info('WhatsApp template sync completed', [
                    'template_name' => $template->name,
                    'old_status' => $template->status->value,
                    'new_status' => $newStatus->value,
                    'api_response' => $response,
                ]);
            } else {
                $this->warn("   ⚠️ Template not found in WhatsApp API");
                Log::warning('WhatsApp template not found in API', [
                    'template_name' => $template->name,
                    'response' => $response,
                ]);
            }
        } catch (\Exception $e) {
            $this->error("   ❌ Error querying status: {$e->getMessage()}");
            
            Log::error('WhatsApp template sync failed', [
                'template_name' => $template->name,
                'error' => $e->getMessage(),
            ]);
            
            return false;
        }

        return true;
    }

    private function displaySummary(int $synced, int $created, int $errors, bool $dryRun): void
    {
        $this->newLine();
        $this->info('══════════════════════════════════════════════════════════');
        $this->info('📊 SYNCHRONIZATION SUMMARY');
        $this->info('══════════════════════════════════════════════════════════');
        
        if ($dryRun) {
            $this->warn('🧪 DRY-RUN MODE - No changes were made');
        }
        
        $this->info("✅ Templates synced: {$synced}");
        $this->info("🚀 Templates created: {$created}");
        
        if ($errors > 0) {
            $this->error("❌ Errors found: {$errors}");
        }
        
        $this->newLine();
        
        if ($synced > 0 || $created > 0) {
            $this->info('✨ Synchronization completed!');
            $this->info('💡 Approved templates can now be used for sending');
        }
    }
}