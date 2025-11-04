<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TicketRoutingService
{
    protected ZohoDeskService $zohoDeskService;
    protected int $maxTicketsPerAgent;

    public function __construct(ZohoDeskService $zohoDeskService)
    {
        $this->zohoDeskService = $zohoDeskService;
        $this->maxTicketsPerAgent = config('zoho.routing.max_tickets_per_agent', 3);
    }

    /**
     * Determine which department should handle the request.
     */
    public function determineDepartment(array $assistantData): string
    {
        $issueType = $assistantData['issue_type'] ?? '';
        $keywords = strtolower($assistantData['description'] ?? '');

        // IT Department
        if (
            str_contains($keywords, 'technical') ||
            str_contains($keywords, 'software') ||
            str_contains($keywords, 'hardware') ||
            str_contains($keywords, 'network') ||
            $issueType === 'technical'
        ) {
            return 'it';
        }

        // Consultant Department
        if (
            str_contains($keywords, 'consultation') ||
            str_contains($keywords, 'advice') ||
            str_contains($keywords, 'recommendation') ||
            $issueType === 'consultation'
        ) {
            return 'consultant';
        }

        // Default: Support
        return 'support';
    }

    /**
     * Find an available agent from the specified department.
     */
    public function findAvailableAgent(string $department): ?Agent
    {
        return Agent::available()
            ->byDepartment($department)
            ->orderBy('current_ticket_count', 'asc')
            ->first();
    }

    /**
     * Assign a ticket to the most available agent.
     */
    public function assignTicketToAgent(Ticket $ticket, string $department): bool
    {
        try {
            DB::beginTransaction();

            $agent = $this->findAvailableAgent($department);

            if (!$agent) {
                Log::warning("No available agent found in department: {$department}");
                return false;
            }

            // If agent has reached their capacity, look for another one
            if (!$agent->hasCapacity()) {
                $agent = $this->findAvailableAgent($department);

                if (!$agent || !$agent->hasCapacity()) {
                    Log::warning("All agents at capacity in department: {$department}");
                    return false;
                }
            }

            // Assign the ticket
            $ticket->update([
                'department' => $department,
                'assigned_agent_id' => $agent->zoho_agent_id,
                'assigned_agent_name' => $agent->name,
                'assigned_at' => now(),
                'status' => 'In Progress',
            ]);

            // Increment agent workload
            $agent->incrementTicketCount();

            // Update in Zoho Desk if applicable
            if ($ticket->zoho_ticket_id) {
                $this->zohoDeskService->updateTicket($ticket->zoho_ticket_id, [
                    'assigneeId' => $agent->zoho_agent_id,
                    'status' => 'In Progress',
                ]);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Ticket Assignment Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Release a ticket from an agent (e.g., when closed or reassigned).
     */
    public function releaseTicketFromAgent(Ticket $ticket): void
    {
        if ($ticket->assigned_agent_id) {
            $agent = Agent::where('zoho_agent_id', $ticket->assigned_agent_id)->first();

            if ($agent) {
                $agent->decrementTicketCount();
            }
        }
    }

    /**
     * Sync agents from Zoho Desk to the local database.
     */
    public function syncAgentsFromZoho(): void
    {
        try {
            $zohoAgents = $this->zohoDeskService->getAgents();

            if (empty($zohoAgents['data'])) {
                return;
            }

            foreach ($zohoAgents['data'] as $zohoAgent) {
                Agent::updateOrCreate(
                    ['zoho_agent_id' => $zohoAgent['id']],
                    [
                        'name' => $zohoAgent['name'],
                        'email' => $zohoAgent['emailId'],
                        'department' => $this->mapZohoDepartment($zohoAgent),
                        'is_available' => $zohoAgent['isAvailable'] ?? true,
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('Sync Agents Error: ' . $e->getMessage());
        }
    }

    /**
     * Map Zoho agent role or department name to a local department.
     */
    protected function mapZohoDepartment(array $zohoAgent): string
    {
        $role = strtolower($zohoAgent['role']['name'] ?? 'support');

        if (str_contains($role, 'it') || str_contains($role, 'technical')) {
            return 'it';
        }

        if (str_contains($role, 'consultant')) {
            return 'consultant';
        }

        return 'support';
    }
}
