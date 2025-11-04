<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use App\Services\ZohoDeskService;
use App\Services\TicketRoutingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TicketController extends Controller
{
    protected $zohoDeskService;
    protected $ticketRoutingService;

    public function __construct(
        ZohoDeskService $zohoDeskService,
        TicketRoutingService $ticketRoutingService
    ) {
        $this->zohoDeskService = $zohoDeskService;
        $this->ticketRoutingService = $ticketRoutingService;
    }

    public function store(TicketRequest $request)
    {
        try {
            DB::beginTransaction();

            // Create ticket locally first
            $ticket = Ticket::create([
                'product_id' => $request->product_id,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'subject' => $request->subject,
                'description' => $request->description,
                'priority' => $request->priority ?? 'Medium',
                'virtual_assistant_data' => $request->assistant_data ?? [],
            ]);

            Log::info('Ticket created locally', ['ticket_number' => $ticket->ticket_number]);

            // Sync to Zoho Desk
            try {
                $contactId = $this->zohoDeskService->getOrCreateContact([
                    'name' => $request->customer_name,
                    'email' => $request->customer_email,
                    'phone' => $request->customer_phone,
                ]);

                if ($contactId) {
                    $zohoTicket = $this->zohoDeskService->createTicket([
                        'contact_id' => $contactId,
                        'subject' => $request->subject,
                        'description' => $request->description,
                        'priority' => $request->priority ?? 'Medium',
                    ]);

                    if ($zohoTicket && isset($zohoTicket['id'])) {
                        $ticket->update(['zoho_ticket_id' => $zohoTicket['id']]);
                        Log::info('Ticket synced to Zoho', ['zoho_id' => $zohoTicket['id']]);
                    }
                }
            } catch (\Exception $zohoError) {
                Log::warning('Zoho sync failed, continuing with local ticket', [
                    'error' => $zohoError->getMessage()
                ]);
            }

            // Assign to local agent
            $department = $this->ticketRoutingService->determineDepartment(
                $request->assistant_data ?? []
            );

            $assigned = $this->ticketRoutingService->assignTicketToAgent($ticket, $department);

            if ($assigned) {
                Log::info('Ticket assigned to agent', [
                    'agent' => $ticket->assigned_agent_name,
                    'department' => $department
                ]);
            } else {
                Log::warning('No available agent found', ['department' => $department]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'ticket_number' => $ticket->ticket_number,
                'message' => 'Ticket created successfully. You will be contacted shortly.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Ticket creation failed', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ticket. Please try again.',
            ], 500);
        }
    }

    public function show($ticketNumber)
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)
            ->with('product')
            ->firstOrFail();
            
        return view('support.ticket', compact('ticket'));
    }
}