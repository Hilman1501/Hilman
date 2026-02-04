<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketFeedback extends Model
{
    protected $table = 'ticket_feedbacks';
    
    protected $fillable = [
        'ticket_id',
        'user_id',
        'feedback',
        'messages',
        'message_count',
    ];

    protected $casts = [
        'messages' => 'array', // Auto cast JSON to array
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}