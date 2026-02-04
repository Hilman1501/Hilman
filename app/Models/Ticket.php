<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'created_by',
        'customer_name',
        'item_name',
        'no_do',
        'priority',
        'complain_group_id',
        'department_id',
        'issue',
        'status',
        'pic',
        'time_to_answer',
        'assigned_to',
        'assigned_at',
        'answered_at',
        'closed_at',
        'answer_by',
        'answer_text',
        'revision_text',
        'revised_at',
        'first_feedback_at',
        'last_feedback_at',
        'time_to_answer_minutes',
        // NCR FIELDS - TAMBAHKAN INI
        'ncr_status',
        'ncr_file_name',
        'ncr_file_path',
        'ncr_notes',
        'ncr_closed_at',
        'ncr_closed_by',
    ];

    protected $dates = [
        'assigned_at',
        'answered_at',
        'closed_at',
        'revised_at',
        'first_feedback_at',
        'last_feedback_at',
        'created_at',
        'updated_at',
        // NCR DATE
        'ncr_closed_at',
    ];

    /**
     * Relasi ke User (pembuat ticket)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User yang di-assign
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Relasi ke ComplainGroup
     */
    public function complainGroup()
    {
        return $this->belongsTo(ComplainGroup::class);
    }

    /**
     * Relasi ke Department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Relasi ke TicketAttachment
     */
    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    /**
     * Relasi ke TicketFeedback
     */
    public function feedbacks()
    {
        return $this->hasMany(TicketFeedback::class)->orderBy('created_at', 'asc');
    }

    /**
     * Method untuk kalkulasi time to answer
     */
    public function calculateTimeToAnswer()
    {
        $feedback = TicketFeedback::where('ticket_id', $this->id)->first();
        
        if (!$feedback || !$feedback->messages || count($feedback->messages) == 0) {
            // Reset jika tidak ada feedback
            $this->first_feedback_at = null;
            $this->last_feedback_at = null;
            $this->time_to_answer_minutes = null;
            $this->save();
            return null;
        }
    
        // Filter hanya feedback dari department (bukan reply dari Marketing)
        $feedbackMessages = collect($feedback->messages)->filter(function($msg) {
            return isset($msg['type']) && $msg['type'] === 'feedback' && 
                   isset($msg['department']) && $msg['department'] !== 'Sales & Marketing';
        })->values();
    
        if ($feedbackMessages->isEmpty()) {
            // Reset jika tidak ada feedback dari department
            $this->first_feedback_at = null;
            $this->last_feedback_at = null;
            $this->time_to_answer_minutes = null;
            $this->save();
            return null;
        }
    
        try {
            // Ambil feedback pertama dan terakhir
            $firstFeedback = $feedbackMessages->first();
            $lastFeedbackMsg = $feedbackMessages->last();
    
            $firstFeedbackTime = Carbon::parse($firstFeedback['created_at']);
            $lastFeedbackTime = Carbon::parse($lastFeedbackMsg['created_at']);
            $createdTime = $this->created_at;
    
            // Update kolom di database
            $this->first_feedback_at = $firstFeedbackTime;
            $this->last_feedback_at = $lastFeedbackTime;
            
            // Hitung total detik lalu ubah ke menit (round ke integer)
            $secondsDiff = $createdTime->diffInSeconds($lastFeedbackTime);
            $minutesDiff = (int) round($secondsDiff / 60);
            
            $this->time_to_answer_minutes = $minutesDiff;
            $this->save();
    
            return $minutesDiff;
        } catch (\Exception $e) {
            \Log::error('Error calculating time to answer for ticket ' . $this->id . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Format time to answer untuk ditampilkan
     */
    public function formatTimeToAnswer()
    {
        if (!$this->created_at || !$this->last_feedback_at) {
            return 'Pending';
        }

        try {
            // Hitung total detik dengan akurat
            $secondsDiff = $this->created_at->diffInSeconds($this->last_feedback_at);
            
            $days = intdiv($secondsDiff, 86400);
            $remaining = $secondsDiff % 86400;
            
            $hours = intdiv($remaining, 3600);
            $remaining = $remaining % 3600;
            
            $minutes = intdiv($remaining, 60);
            $seconds = $remaining % 60;

            if ($days > 0) {
                return "{$days}d {$hours}h {$minutes}m {$seconds}s";
            } elseif ($hours > 0) {
                return "{$hours}h {$minutes}m {$seconds}s";
            } elseif ($minutes > 0) {
                return "{$minutes}m {$seconds}s";
            } else {
                return "{$seconds}s";
            }
        } catch (\Exception $e) {
            return 'Pending';
        }
    }
}