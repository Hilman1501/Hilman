<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Helper method untuk get effective department
     */
    private function getEffectiveDepartment()
    {
        $user = auth()->user();
        
        // Super access departments dapat switch role
        $superDepartments = ['edc', 'plant 1 (tangerang)'];
        $normalizedUserDept = strtolower(trim($user->department));
        
        if (in_array($normalizedUserDept, $superDepartments) && session()->has('edc_role')) {
            return session('edc_role');
        }
        
        return $user->department;
    }

    public function index()
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            // Base query dengan filter department
            $ticketQuery = Ticket::query();
            
            // Filter berdasarkan effective department
            if (in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                $userDepartment = Department::where('name', $effectiveDepartment)->first();
                if ($userDepartment) {
                    $ticketQuery->where('department_id', $userDepartment->id);
                }
            }
            
            // Get all tickets
            $allTickets = $ticketQuery->get();
            
            // Statistics
            $totalTickets = $allTickets->count();
            $openTickets = $allTickets->where('status', 'Open')->count();
            $assignedTickets = $allTickets->where('status', 'Assigned')->count();
            $closedTickets = $allTickets->where('status', 'Close')->count();
            
            // ========== NCR STATISTICS ==========
            // Get closed tickets only (NCR candidates)
            $closedTicketsForNcr = $allTickets->where('status', 'Close');
            
            // Count NCR status
            $ncrWithout = $closedTicketsForNcr->filter(function($ticket) {
                return $ticket->ncr_status === 'Close - Without NCR';
            })->count();
            
            $ncrWith = $closedTicketsForNcr->filter(function($ticket) {
                return $ticket->ncr_status === 'Close - With NCR';
            })->count();
            
            $ncrOpen = $closedTicketsForNcr->filter(function($ticket) {
                return !$ticket->ncr_status || 
                       $ticket->ncr_status === 'Open' || 
                       !str_contains($ticket->ncr_status, 'Close');
            })->count();
            
            // NCR Data for pie chart
            $ncrData = [
                'without' => $ncrWithout,
                'with' => $ncrWith,
                'open' => $ncrOpen,
                'total' => $closedTicketsForNcr->count()
            ];
            
            // Group tickets by month and priority (last 6 months)
            $monthlyData = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $monthKey = $date->format('Y-m');
                $monthLabel = $date->format('M Y');
                
                $monthTickets = $allTickets->filter(function($ticket) use ($date) {
                    return $ticket->created_at->format('Y-m') === $date->format('Y-m');
                });
                
                $monthlyData[$monthKey] = [
                    'label' => $monthLabel,
                    'HIGH' => $monthTickets->where('priority', 'HIGH')->count(),
                    'MEDIUM' => $monthTickets->where('priority', 'MEDIUM')->count(),
                    'LOW' => $monthTickets->where('priority', 'LOW')->count(),
                ];
            }
            
            // Time to Finish by Priority per Month (Average Response Time)
            $monthlyTimeData = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $monthKey = $date->format('Y-m');
                $monthLabel = $date->format('M Y');
                
                $monthTickets = $allTickets->filter(function($ticket) use ($date) {
                    return $ticket->created_at->format('Y-m') === $date->format('Y-m');
                });
                
                $monthlyTimeData[$monthKey] = [
                    'label' => $monthLabel,
                    'HIGH' => 0,
                    'MEDIUM' => 0,
                    'LOW' => 0,
                ];
                
                // Calculate average time for each priority in this month
                foreach (['HIGH', 'MEDIUM', 'LOW'] as $priority) {
                    $priorityTickets = $monthTickets->where('priority', $priority)->filter(function($ticket) {
                        return $ticket->time_to_answer_minutes !== null;
                    });
                    
                    if ($priorityTickets->count() > 0) {
                        $avgMinutes = $priorityTickets->avg('time_to_answer_minutes');
                        // Convert to hours
                        $monthlyTimeData[$monthKey][$priority] = round($avgMinutes / 60, 2);
                    }
                }
            }
            
            // Recent Tickets
            $recentTickets = (clone $ticketQuery)
                ->with(['complainGroup', 'department', 'user'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            // Tickets by Complain Group
            $ticketsByGroup = (clone $ticketQuery)
                ->select('complain_group_id', DB::raw('count(*) as total'))
                ->with('complainGroup')
                ->groupBy('complain_group_id')
                ->get();

            Log::info('Dashboard accessed', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'total_tickets' => $totalTickets
            ]);

            return view('dashboard.index', compact(
                'totalTickets',
                'openTickets',
                'assignedTickets',
                'closedTickets',
                'ncrData',
                'monthlyData',
                'monthlyTimeData',
                'recentTickets',
                'ticketsByGroup'
            ));
            
        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage());
            return view('dashboard.index', [
                'totalTickets' => 0,
                'openTickets' => 0,
                'assignedTickets' => 0,
                'closedTickets' => 0,
                'ncrData' => ['without' => 0, 'with' => 0, 'open' => 0, 'total' => 0],
                'monthlyData' => [],
                'monthlyTimeData' => [],
                'recentTickets' => [],
                'ticketsByGroup' => []
            ]);
        }
    }
}