<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;

class DiagnoseZoho extends Command
{
    protected $signature = 'zoho:diagnose';
    protected $description = 'Diagnose Zoho Desk API issues';

    public function handle()
    {
        $this->info('🔍 Diagnosing Zoho Desk Configuration...');
        $this->newLine();

        // Get config
        $orgId = config('zoho.desk.org_id');
        $apiDomain = config('zoho.desk.api_domain');
        $baseUrl = rtrim($apiDomain, '/') . '/api/v1';

        $this->info("Org ID: {$orgId}");
        $this->info("Base URL: {$baseUrl}");
        $this->newLine();

        // Get token
        $service = app(\App\Services\ZohoDeskService::class);
        $token = $service->testConnection();

        if (!$token) {
            $this->error('Failed to get access token');
            return 1;
        }

        $this->info('✅ Access token: ' . substr($token, 0, 30) . '...');
        $this->newLine();

        // Test different header formats
        $client = new Client(['http_errors' => false]);

        // Test 1: orgId as header
        $this->info('Test 1: orgId as header...');
        $response = $client->get("{$baseUrl}/contacts", [
            'headers' => [
                'Authorization' => "Zoho-oauthtoken {$token}",
                'orgId' => $orgId,
            ],
            'query' => ['limit' => 1]
        ]);
        $this->line("Status: {$response->getStatusCode()}");
        if ($response->getStatusCode() !== 200) {
            $this->line("Body: " . $response->getBody()->getContents());
        }
        $this->newLine();

        // Test 2: orgId as query parameter
        $this->info('Test 2: orgId as query parameter...');
        $response = $client->get("{$baseUrl}/contacts", [
            'headers' => [
                'Authorization' => "Zoho-oauthtoken {$token}",
            ],
            'query' => ['orgId' => $orgId, 'limit' => 1]
        ]);
        $this->line("Status: {$response->getStatusCode()}");
        if ($response->getStatusCode() === 200) {
            $this->info('✅ This format works!');
        } else {
            $this->line("Body: " . $response->getBody()->getContents());
        }
        $this->newLine();

        // Test 3: Try getting org info
        $this->info('Test 3: Getting organization info...');
        $response = $client->get("{$baseUrl}/organizationInfo", [
            'headers' => [
                'Authorization' => "Zoho-oauthtoken {$token}",
                'orgId' => $orgId,
            ],
        ]);
        $this->line("Status: {$response->getStatusCode()}");
        if ($response->getStatusCode() === 200) {
            $body = json_decode($response->getBody(), true);
            $this->info('Organization: ' . ($body['orgName'] ?? 'N/A'));
        } else {
            $this->line("Body: " . $response->getBody()->getContents());
        }

        return 0;
    }
}