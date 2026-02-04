<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketNotification;
use App\Models\Ticket;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'email:test 
                            {type=created : Type of email (created|feedback|approved)} 
                            {--ticket= : Ticket ID to use}
                            {--email=adigaarminda@gmail.com : Email address to send to}';

    /**
     * The console command description.
     */
    protected $description = 'Test email notifications for ticket system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        $ticketId = $this->option('ticket');
        $email = $this->option('email');

        // Validate type
        if (!in_array($type, ['created', 'feedback', 'approved'])) {
            $this->error('Invalid email type! Use: created, feedback, or approved');
            return 1;
        }

        // Get ticket
        if ($ticketId) {
            $ticket = Ticket::find($ticketId);
            if (!$ticket) {
                $this->error("Ticket with ID {$ticketId} not found!");
                return 1;
            }
        } else {
            $ticket = Ticket::with(['complainGroup', 'department', 'user'])->latest()->first();
            if (!$ticket) {
                $this->error('No tickets found in database!');
                return 1;
            }
        }

        $this->info("Testing {$type} email notification...");
        $this->line("Ticket: {$ticket->ticket_number}");
        $this->line("Sending to: {$email}");
        $this->newLine();

        try {
            // Prepare additional data based on type
            $additionalData = [];
            
            switch ($type) {
                case 'feedback':
                    $additionalData = [
                        'sender_name' => 'Test User',
                        'message' => 'This is a test feedback message from the email testing command.'
                    ];
                    break;
                    
                case 'approved':
                    $additionalData = [
                        'approved_by' => 'Test Marketing User'
                    ];
                    break;
            }

            // Send email
            Mail::to($email)->send(new TicketNotification($ticket, $type, $additionalData));

            $this->newLine();
            $this->info('✓ Email sent successfully!');
            $this->line("Check your inbox at: {$email}");
            
            return 0;

        } catch (\Exception $e) {
            $this->newLine();
            $this->error('✗ Failed to send email!');
            $this->error('Error: ' . $e->getMessage());
            $this->newLine();
            $this->line('Troubleshooting tips:');
            $this->line('1. Check your .env MAIL_* configuration');
            $this->line('2. Verify MAIL_HOST and MAIL_PORT are correct');
            $this->line('3. For Gmail, use App Password instead of regular password');
            $this->line('4. Check Laravel logs: tail -f storage/logs/laravel.log');
            
            return 1;
        }
    }
}