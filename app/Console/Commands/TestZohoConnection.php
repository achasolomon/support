<?php

namespace App\Console\Commands;

use App\Services\ZohoDeskService;
use Illuminate\Console\Command;

class TestZohoConnection extends Command
{
    protected $signature = 'zoho:test';
    protected $description = 'Test Zoho Desk API connection';

    public function handle()
    {
        $this->info('🔍 Testing Zoho Desk Connection...');
        $this->newLine();

        try {
            $service = app(ZohoDeskService::class);
            
            // Test 1: Get Access Token
            $this->info('Test 1: Getting access token...');
            $token = $service->testConnection();
            
            if ($token) {
                $this->info('✅ Access token generated successfully');
            } else {
                $this->error('❌ Failed to get access token');
                return 1;
            }

            // Test 2: Get Agents
            $this->info('Test 2: Fetching agents...');
            $agents = $service->getAgents();
            
            if (!empty($agents['data'])) {
                $this->info('✅ Found ' . count($agents['data']) . ' agents');
                foreach ($agents['data'] as $agent) {
                    $this->line('  - ' . $agent['name']);
                }
            } else {
                $this->warn('⚠️  No agents found');
            }

            $this->newLine();
            $this->info('✅ All tests passed!');
            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Test failed: ' . $e->getMessage());
            return 1;
        }
    }
}