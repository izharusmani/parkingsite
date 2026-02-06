<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Add this line to import the User model
use App\Models\Agent; // Optional if you have a separate Agent model
use Illuminate\Support\Str;
use App\ParkingSpace;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'ticket_id', 'parking_space_id', 'subject', 'description', 'category_id',
        'priority_id', 'status_id', 'assigned_to', 'escalated_level',
    ];

    // User who raised the ticket
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Unknown User',
        ]);
    }

    // Assigned agent
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'assigned_to')->withDefault([
            'name' => 'Agent not assigned yet.',
        ]);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to')->withDefault([
            'name' => 'Agent not assigned yet.',
        ]);
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class);
    }

    public function priority()
    {
        return $this->belongsTo(TicketPriority::class);
    }

    public function status()
    {
        return $this->belongsTo(TicketStatus::class);
    }

    public function replies()
    {
        return $this->hasMany(TicketReply::class);
    }

    public function escalations()
    {
        return $this->hasMany(EscalationRule::class, 'ticket_id');
    }

    // Parking space relation
    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class)->withDefault([
            'name' => 'No Parking Space Assigned',
        ]);
    }

    /**
     * Generate a unique ticket ID
     */
    public static function generateTicketId()
    {
        return 'TCK-' . strtoupper(Str::random(6)) . '-' . time();
    }
}
