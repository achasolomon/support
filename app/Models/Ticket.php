<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'product_id',
        'zoho_ticket_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'subject',
        'description',
        'priority',
        'status',
        'department',
        'assigned_agent_id',
        'assigned_agent_name',
        'virtual_assistant_data',
        'assigned_at',
        'closed_at',
    ];

    protected $casts = [
        'virtual_assistant_data' => 'array',
        'assigned_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'Open');
    }

    public function scopeByAgent($query, $agentId)
    {
        return $query->where('assigned_agent_id', $agentId);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            $ticket->ticket_number = 'TKT-' . strtoupper(uniqid());
        });
    }
}