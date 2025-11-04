<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatSession extends Model
{
    protected $fillable = [
        'session_id',
        'visitor_id',
        'zoho_chat_id',
        'customer_name',
        'customer_email',
        'ticket_id',
        'status',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($session) {
            $session->session_id = 'CHAT-' . uniqid();
            $session->started_at = now();
        });
    }
}