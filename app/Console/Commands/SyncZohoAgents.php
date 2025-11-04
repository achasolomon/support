<?php

namespace App\Console\Commands;

use App\Services\TicketRoutingService;
use Illuminate\Console\Command;

class SyncZohoAgents extends Command
{
    protected $signature = 'zoho:sync-agents';
    protected $description = 'Sync agents from Zoho Desk to local database';

    public function handle(TicketRoutingService $routingService)
    {
        $this->info('🔄 Syncing agents from Zoho Desk...');
        $this->newLine();

        try {
            $routingService->syncAgentsFromZoho();
            
            // Show synced agents
            $agents = \App\Models\Agent::all();
            
            if ($agents->count() > 0) {
                $this->info("✅ Synced {$agents->count()} agents:");
                $this->newLine();
                
                foreach ($agents as $agent) {
                    $this->line("  - {$agent->name} ({$agent->email}) - {$agent->department}");
                }
            } else {
                $this->warn('⚠️  No agents found in Zoho Desk');
                $this->info('Make sure you have created agents in your Zoho Desk account');
            }
            
            $this->newLine();
            $this->info('✅ Sync completed!');
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('❌ Sync failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}