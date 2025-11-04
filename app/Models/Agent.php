<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        'zoho_agent_id',
        'name',
        'email',
        'department',
        'is_available',
        'current_ticket_count',
        'max_ticket_capacity',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function hasCapacity(): bool
    {
        return $this->is_available && 
               $this->current_ticket_count < $this->max_ticket_capacity;
    }

    public function incrementTicketCount()
    {
        $this->increment('current_ticket_count');
    }

    public function decrementTicketCount()
    {
        if ($this->current_ticket_count > 0) {
            $this->decrement('current_ticket_count');
        }
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
            ->whereColumn('current_ticket_count', '<', 'max_ticket_capacity');
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }
}