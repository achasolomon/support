@extends('layouts.app')

@section('title', 'Ticket #' . $ticket->ticket_number)

@section('content')
<div class="main-content">
    <div class="container" style="max-width: 800px;">
        <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="border-bottom: 1px solid #e1e8ed; padding-bottom: 1rem; margin-bottom: 2rem;">
                <h1 style="margin-bottom: 0.5rem;">Ticket #{{ $ticket->ticket_number }}</h1>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                    <span style="padding: 0.25rem 0.75rem; background: {{ $ticket->status === 'Open' ? '#fef3c7' : ($ticket->status === 'In Progress' ? '#dbeafe' : ($ticket->status === 'Closed' ? '#d1fae5' : '#fee2e2')) }}; color: {{ $ticket->status === 'Open' ? '#92400e' : ($ticket->status === 'In Progress' ? '#1e40af' : ($ticket->status === 'Closed' ? '#065f46' : '#991b1b')) }}; border-radius: 4px; font-size: 0.9rem; font-weight: 600;">
                        {{ $ticket->status }}
                    </span>
                    <span style="padding: 0.25rem 0.75rem; background: #f3f4f6; color: #374151; border-radius: 4px; font-size: 0.9rem;">
                        {{ $ticket->priority }}
                    </span>
                    @if($ticket->department)
                        <span style="padding: 0.25rem 0.75rem; background: #f0f4ff; color: #05616dff; border-radius: 4px; font-size: 0.9rem;">
                            {{ ucfirst($ticket->department) }}
                        </span>
                    @endif
                </div>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">{{ $ticket->subject }}</h2>
                <p style="color: #666; white-space: pre-wrap;">{{ $ticket->description }}</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; padding: 1.5rem; background: #f8f9fa; border-radius: 8px;">
                <div>
                    <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Customer</p>
                    <p style="font-weight: 600;">{{ $ticket->customer_name }}</p>
                    <p style="color: #666; font-size: 0.9rem;">{{ $ticket->customer_email }}</p>
                    @if($ticket->customer_phone)
                        <p style="color: #666; font-size: 0.9rem;">{{ $ticket->customer_phone }}</p>
                    @endif
                </div>

                @if($ticket->product)
                    <div>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Product</p>
                        <p style="font-weight: 600;">{{ $ticket->product->name }}</p>
                    </div>
                @endif

                @if($ticket->assigned_agent_name)
                    <div>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Assigned To</p>
                        <p style="font-weight: 600;">{{ $ticket->assigned_agent_name }}</p>
                    </div>
                @endif

                <div>
                    <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Created</p>
                    <p style="font-weight: 600;">{{ $ticket->created_at->format('M d, Y') }}</p>
                    <p style="color: #666; font-size: 0.9rem;">{{ $ticket->created_at->format('h:i A') }}</p>
                </div>
            </div>

            @if($ticket->status !== 'Closed')
                <div style="margin-top: 2rem; padding: 1.5rem; background: #f0f4ff; border-radius: 8px; text-align: center;">
                    <p style="color: #05616dff; font-weight: 600; margin-bottom: 0.5rem;">
                        Your ticket is being processed
                    </p>
                    <p style="color: #666; font-size: 0.9rem;">
                        @if($ticket->assigned_agent_name)
                            {{ $ticket->assigned_agent_name }} will contact you shortly
                        @else
                            We're assigning an agent to your ticket
                        @endif
                    </p>
                </div>
            @else
                <div style="margin-top: 2rem; padding: 1.5rem; background: #d1fae5; border-radius: 8px; text-align: center;">
                    <p style="color: #065f46; font-weight: 600;">
                        ✓ This ticket has been resolved
                    </p>
                </div>
            @endif
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('support.index') }}" style="color: #666; text-decoration: none;">
                ← Back to Support Home
            </a>
        </div>
    </div>
</div>
@endsection