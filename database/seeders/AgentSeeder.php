<?php

namespace Database\Seeders;

use App\Models\Agent;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    public function run(): void
    {
        $agents = [
            // IT Department Agents
            [
                'zoho_agent_id' => 'IT_AGENT_001',
                'name' => 'John Tech',
                'email' => 'john.tech@example.com',
                'department' => 'it',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            [
                'zoho_agent_id' => 'IT_AGENT_002',
                'name' => 'Sarah Network',
                'email' => 'sarah.network@example.com',
                'department' => 'it',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            [
                'zoho_agent_id' => 'IT_AGENT_003',
                'name' => 'Michael Systems',
                'email' => 'michael.systems@example.com',
                'department' => 'it',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            
            // Consultant Agents
            [
                'zoho_agent_id' => 'CONSULTANT_001',
                'name' => 'Mike Advisor',
                'email' => 'mike.advisor@example.com',
                'department' => 'consultant',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            [
                'zoho_agent_id' => 'CONSULTANT_002',
                'name' => 'Lisa Expert',
                'email' => 'lisa.expert@example.com',
                'department' => 'consultant',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            [
                'zoho_agent_id' => 'CONSULTANT_003',
                'name' => 'Robert Consultant',
                'email' => 'robert.consultant@example.com',
                'department' => 'consultant',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            
            // Support Agents
            [
                'zoho_agent_id' => 'SUPPORT_001',
                'name' => 'David Help',
                'email' => 'david.help@example.com',
                'department' => 'support',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            [
                'zoho_agent_id' => 'SUPPORT_002',
                'name' => 'Emma Care',
                'email' => 'emma.care@example.com',
                'department' => 'support',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            [
                'zoho_agent_id' => 'SUPPORT_003',
                'name' => 'Tom Assist',
                'email' => 'tom.assist@example.com',
                'department' => 'support',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
            [
                'zoho_agent_id' => 'SUPPORT_004',
                'name' => 'Jessica Support',
                'email' => 'jessica.support@example.com',
                'department' => 'support',
                'is_available' => true,
                'current_ticket_count' => 0,
                'max_ticket_capacity' => 3,
            ],
        ];

        foreach ($agents as $agent) {
            Agent::updateOrCreate(
                ['zoho_agent_id' => $agent['zoho_agent_id']],
                $agent
            );
        }

        $this->command->info('✓ Agents seeded successfully!');
        $this->command->info('   - IT Department: 3 agents');
        $this->command->info('   - Consultants: 3 agents');
        $this->command->info('   - Support: 4 agents');
    }
}