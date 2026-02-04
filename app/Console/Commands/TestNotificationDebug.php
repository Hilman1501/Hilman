<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Ticket;
use App\Models\ComplainGroup;
use App\Models\EmailNotificationSetting;
use Illuminate\Support\Facades\Log;

class TestNotificationDebug extends Command
{
    protected $signature = 'notification:debug {ticket_id?}';
    protected $description = 'Debug notification system for a specific ticket';

    public function handle()
    {
        $ticketId = $this->argument('ticket_id');
        
        $this->info('=== NOTIFICATION DEBUG TOOL ===');
        $this->newLine();
        
        // 1. CEK USER ARIEL PPIC
        $this->info('1. Checking user: ariel ppic');
        $user = User::where('name', 'ariel ppic')->with('roles')->first();
        
        if (!$user) {
            $this->error('User not found!');
            return;
        }
        
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['Department', $user->department],
                ['Roles', $user->roles->pluck('name')->implode(', ')],
            ]
        );
        
        // 2. CEK NOTIFICATION SETTINGS
        $this->newLine();
        $this->info('2. Checking notification settings');
        $settings = EmailNotificationSetting::where('user_id', $user->id)->first();
        
        if (!$settings) {
            $this->warn('No settings found - will use default (all enabled)');
        } else {
            $this->table(
                ['Setting', 'Value'],
                [
                    ['receive_ticket_created', $settings->receive_ticket_created ? '✓ YES' : '✗ NO'],
                    ['receive_ticket_feedback', $settings->receive_ticket_feedback ? '✓ YES' : '✗ NO'],
                    ['receive_ticket_approved', $settings->receive_ticket_approved ? '✓ YES' : '✗ NO'],
                    ['is_active', $settings->is_active ? '✓ ACTIVE' : '✗ INACTIVE'],
                ]
            );
        }
        
        // 3. CEK COMPLAIN GROUPS
        $this->newLine();
        $this->info('3. Checking available complain groups');
        $complainGroups = ComplainGroup::where('is_active', true)
            ->with('department')
            ->get();
        
        $cgData = $complainGroups->map(function($cg) use ($user) {
            $isMatch = $this->checkRoleMatch($user, $cg->target_role);
            return [
                $cg->id,
                $cg->name,
                $cg->department->name ?? 'N/A',
                $cg->target_role ?? 'ALL',
                $isMatch ? '✓ MATCH' : '✗ NO MATCH'
            ];
        });
        
        $this->table(
            ['ID', 'Name', 'Department', 'Target Role', 'User Match'],
            $cgData
        );
        
        // 4. TEST SPECIFIC TICKET (jika ada)
        if ($ticketId) {
            $this->newLine();
            $this->info('4. Checking specific ticket');
            $ticket = Ticket::with(['complainGroup', 'department'])->find($ticketId);
            
            if (!$ticket) {
                $this->error('Ticket not found!');
                return;
            }
            
            $this->table(
                ['Field', 'Value'],
                [
                    ['Ticket ID', $ticket->id],
                    ['Ticket Number', $ticket->ticket_number],
                    ['Customer', $ticket->customer_name],
                    ['Department', $ticket->department->name ?? 'N/A'],
                    ['Complain Group', $ticket->complainGroup->name ?? 'N/A'],
                    ['Target Role', $ticket->complainGroup->target_role ?? 'ALL'],
                    ['Status', $ticket->status],
                ]
            );
            
            // CEK APAKAH USER ELIGIBLE
            $targetRole = $ticket->complainGroup->target_role ?? null;
            $isEligible = $this->checkEligibility($user, $targetRole, $settings);
            
            $this->newLine();
            if ($isEligible) {
                $this->info('✓ User SHOULD RECEIVE notification for this ticket');
            } else {
                $this->error('✗ User SHOULD NOT RECEIVE notification for this ticket');
                $this->warn('Reasons:');
                if (!$settings || !$settings->is_active) {
                    $this->line('  - Notification is disabled');
                }
                if (!$this->checkRoleMatch($user, $targetRole)) {
                    $this->line('  - Role does not match target_role');
                }
            }
        }
        
        // 5. SIMULATE EMAIL SENDING
        $this->newLine();
        $this->info('5. Email configuration check');
        $this->line('MAIL_MAILER: ' . config('mail.default'));
        $this->line('MAIL_FROM_ADDRESS: ' . config('mail.from.address'));
        $this->line('MAIL_FROM_NAME: ' . config('mail.from.name'));
        
        return Command::SUCCESS;
    }
    
    private function checkRoleMatch($user, $targetRole)
    {
        if (!$targetRole) {
            return true; // No target role = all users
        }
        
        $deliveryRoles = ['staff_delivery', 'spv_delivery'];
        $packagingRoles = ['staff_logistik', 'spv_logistik'];
        
        $userRoles = $user->roles->pluck('name')->toArray();
        
        if (in_array($targetRole, $deliveryRoles)) {
            return !empty(array_intersect($userRoles, $deliveryRoles));
        }
        
        if (in_array($targetRole, $packagingRoles)) {
            return !empty(array_intersect($userRoles, $packagingRoles));
        }
        
        return in_array($targetRole, $userRoles);
    }
    
    private function checkEligibility($user, $targetRole, $settings)
    {
        // Cek role match
        if (!$this->checkRoleMatch($user, $targetRole)) {
            return false;
        }
        
        // Jika tidak ada settings, default eligible
        if (!$settings) {
            return true;
        }
        
        // Cek is_active dan receive_ticket_created
        return $settings->is_active && $settings->receive_ticket_created;
    }
}