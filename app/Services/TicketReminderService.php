<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use App\Mail\TicketReminderNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TicketReminderService
{
    public function sendReminders(): void
    {
        $tickets = Ticket::where('status', '!=', 'Close')
            ->whereNotNull('priority')
            ->where(function ($q) {
                $q->whereNull('last_reminder_sent_at')
                  ->orWhereRaw("
                      last_reminder_sent_at <= NOW() - 
                      (CASE 
                          WHEN priority = 'HIGH' THEN INTERVAL '1 day'
                          WHEN priority = 'MEDIUM' THEN INTERVAL '2 days'
                          ELSE INTERVAL '3 days'
                      END)
                  ");
            })
            ->with('department')
            ->get();

        foreach ($tickets as $ticket) {
            $this->sendReminderEmail($ticket);

            $ticket->update([
                'last_reminder_sent_at' => now(),
            ]);
        }
    }

    private function sendReminderEmail(Ticket $ticket): void
    {

        $users = User::query()
            ->join(
                'email_notification_settings',
                'users.id',
                '=',
                'email_notification_settings.user_id'
            )
            ->where('users.department', $ticket->department->name)
            ->where('email_notification_settings.is_active', true)
            ->select('users.email')
            ->get();
        
        $dummyEmails = [
            'dummyvendor1122@gmail.com',
            'Frastio.Amchory@lautanairindonesia.com'
            ];

        foreach ($users as $user) {
            if ($user->email) {
                Mail::to($user->email)
                    ->send(new TicketReminderNotification($ticket));
            }
        }

        foreach ($dummyEmails as $email) {
            Mail::to($email)
                ->send(new TicketReminderNotification($ticket));
        }
    }
}
