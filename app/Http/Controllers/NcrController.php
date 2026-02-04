<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketNotification;

class NcrController extends Controller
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

    /**
     * Display NCR History page
     */
    public function history()
    {
        return view('ncr.history');
    }

    /**
     * Get NCR history list (closed tickets auto menjadi open NCR)
     * FILTERED BY EFFECTIVE DEPARTMENT
     */
    public function historyList(Request $request)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            // Get effective department
            $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
            
            if (!$userDepartment) {
                return response()->json(['error' => 'Department not found'], 404);
            }
            
            // Hanya ambil ticket yang sudah close DAN sesuai effective department
            $query = Ticket::query()
                ->with(['complainGroup', 'department', 'user'])
                ->where('status', 'Close')
                ->where('department_id', $userDepartment->id);

            // Filter by priority
            if ($request->priority) {
                $query->where('priority', $request->priority);
            }

            // Filter by date range
            if ($request->date_from) {
                $dateFrom = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date_from)->startOfDay();
                $query->where('created_at', '>=', $dateFrom);
            }

            if ($request->date_to) {
                $dateTo = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date_to)->endOfDay();
                $query->where('created_at', '<=', $dateTo);
            }
            
            $tickets = $query->orderByDesc('created_at')->get();
            
            Log::info('NCR history list loaded', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'total_ncr' => $tickets->count()
            ]);
            
            return response()->json($tickets->map(function($t) {
                $t->calculateTimeToAnswer();
                $formattedTime = $t->formatTimeToAnswer();

                // Get ncr_status from database
                $ncrStatus = $t->ncr_status;
                
                // Determine display status
                if (!$ncrStatus || trim($ncrStatus) === '' || strtolower(trim($ncrStatus)) === 'open') {
                    $displayStatus = 'Open';
                } else {
                    $displayStatus = (stripos($ncrStatus, 'close') !== false) ? 'Close' : 'Open';
                }

                return [
                    'id' => $t->id,
                    'ticket_number' => $t->ticket_number ?? 'N/A',
                    'no_do' => $t->no_do ?? null, 
                    'customer_name' => $t->customer_name ?? 'N/A',
                    'item_name' => $t->item_name ?? null, 
                    'priority' => $t->priority ?? 'MEDIUM',
                    'status' => $displayStatus,
                    'ncr_status' => $ncrStatus ?: 'Open',
                    'original_status' => $t->status,
                    'pic' => $t->pic ?? '-',
                    'complain_group' => optional($t->complainGroup)->name ?? '-',
                    'department' => optional($t->department)->name ?? '-',
                    'time_to_answer' => $formattedTime,
                    'created_by_name' => optional($t->user)->name ?? '-', 
                    'created_at' => $t->created_at->format('d/m/Y H:i'),
                    'created_at_timestamp' => $t->created_at->timestamp,
                    'closed_at' => $t->updated_at->format('d/m/Y H:i'),
                ];
            }));
        } catch (\Exception $e) {
            Log::error('List NCR history error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show NCR detail
     */
    public function show($id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::find($id);
            
            if (!$ticket) {
                abort(404, 'NCR not found');
            }

            // Cek apakah ticket sudah close
            if ($ticket->status !== 'Close') {
                abort(403, 'This ticket is not yet closed');
            }

            // Cek apakah user bisa akses NCR ini (sesuai effective department)
            $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
            if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                Log::warning('Unauthorized NCR access attempt', [
                    'user_id' => $user->id,
                    'effective_department' => $effectiveDepartment,
                    'ticket_department_id' => $ticket->department_id
                ]);
                abort(403, 'You can only access NCR from your department');
            }

            $ticket->load(['complainGroup', 'department', 'user', 'assignedUser', 'attachments']);

            Log::info('NCR detail accessed', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'ncr_id' => $ticket->id
            ]);

            return view('ncr.show', compact('ticket'));

        } catch (\Exception $e) {
            Log::error('NCR show error: ' . $e->getMessage());
            abort(500, 'Failed to load NCR');
        }
    }

    /**
     * Get messages for NCR
     */
    public function getMessages($id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            // Cek apakah ticket sudah close
            if ($ticket->status !== 'Close') {
                return response()->json([
                    'success' => false, 
                    'message' => 'This ticket is not yet closed'
                ], 403);
            }

            // Cek department access dengan effective department
            $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
            if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                return response()->json([
                    'success' => false, 
                    'message' => 'You can only access NCR from your department'
                ], 403);
            }

            $feedback = TicketFeedback::where('ticket_id', $id)->first();
            
            if (!$feedback) {
                return response()->json([
                    'success' => true,
                    'messages' => []
                ]);
            }

            $messages = $feedback->messages ?? [];
            
            $formattedMessages = collect($messages)->map(function($msg) {
                $createdAt = \Carbon\Carbon::parse($msg['created_at']);
                $createdAt = $createdAt->setTimezone('Asia/Jakarta');
                $today = \Carbon\Carbon::today('Asia/Jakarta');
                $yesterday = \Carbon\Carbon::yesterday('Asia/Jakarta');
                $messageDate = $createdAt->toDateString();

                if ($messageDate == $today->toDateString()) {
                    $formattedDate = 'Today ' . $createdAt->format('H:i');
                } elseif ($messageDate == $yesterday->toDateString()) {
                    $formattedDate = 'Yesterday ' . $createdAt->format('H:i');
                } else {
                    $formattedDate = $createdAt->format('d M Y H:i');
                }

                return [
                    'id' => $msg['id'],
                    'message' => $msg['message'] ?? '',
                    'user_name' => $msg['user_name'],
                    'user_id_card' => $msg['user_id_card'] ?? null,
                    'department' => $msg['department'] ?? null,
                    'type' => $msg['type'] ?? 'feedback',
                    'is_approved' => $msg['is_approved'] ?? false,
                    'attachment_file_name' => $msg['attachment_file_name'] ?? null,
                    'attachment_file_path' => $msg['attachment_file_path'] ?? null,
                    'created_at' => $formattedDate,
                    'raw_date' => $createdAt->toISOString(),
                    'timestamp' => $createdAt->timestamp,
                ];
            });

            return response()->json([
                'success' => true,
                'messages' => $formattedMessages
            ]);

        } catch (\Exception $e) {
            Log::error('Get NCR messages error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load messages: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store feedback for NCR
     */
    public function storeFeedback(Request $request, $id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            // Cek apakah user dari PPIC & Logistic atau Product Development & QA
            if (!in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Only PPIC & Logistic or Product Development & QA can add feedback to NCR'
                ], 403);
            }

            // Cek department access dengan effective department
            $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
            if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                return response()->json([
                    'success' => false, 
                    'message' => 'You can only add feedback to NCR from your department'
                ], 403);
            }
            
            $validated = $request->validate([
                'feedback' => 'nullable|string',
                'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx',
            ]);
    
            if (!$request->feedback && !$request->hasFile('attachment')) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Please provide a message or attachment'
                ], 400);
            }
    
            $feedback = TicketFeedback::firstOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'user_id' => $user->id,
                    'messages' => [],
                    'message_count' => 0,
                ]
            );
    
            $messages = $feedback->messages ?? [];
            
            $attachmentFileName = null;
            $attachmentFilePath = null;
            
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->store('ncr/message_attachments', 'public');
                $attachmentFileName = $file->getClientOriginalName();
                $attachmentFilePath = $path;
            }
            
            $newMessage = [
                'id' => uniqid('ncr_msg_'),
                'message' => $validated['feedback'] ?? '',
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_id_card' => $user->id_card,
                'department' => $effectiveDepartment,
                'type' => 'ncr_feedback',
                'is_approved' => false,
                'attachment_file_name' => $attachmentFileName,
                'attachment_file_path' => $attachmentFilePath,
                'created_at' => now()->toISOString(),
            ];
            
            $messages[] = $newMessage;
            
            $feedback->update([
                'messages' => $messages,
                'message_count' => count($messages),
            ]);

            Log::info('NCR feedback added', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'ncr_id' => $ticket->id
            ]);
    
            return response()->json([
                'success' => true, 
                'message' => 'NCR feedback sent successfully',
                'data' => $newMessage
            ]);
            
        } catch (\Exception $e) {
            Log::error('NCR feedback error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit NCR feedback: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Safe update method that bypasses foreign key constraint
     */
    private function safeUpdateTicket($ticket, $attributes)
    {
        try {
            $ticket->update($attributes);
            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            if (str_contains($e->getMessage(), 'tickets_ncr_closed_by_foreign')) {
                DB::statement('SET CONSTRAINTS ALL DEFERRED');
                
                $updateQuery = "UPDATE tickets SET ";
                $updateParts = [];
                $bindings = [];
                
                foreach ($attributes as $key => $value) {
                    $updateParts[] = "$key = ?";
                    $bindings[] = $value;
                }
                
                $updateParts[] = "updated_at = ?";
                $bindings[] = now();
                $bindings[] = $ticket->id;
                
                $updateQuery .= implode(', ', $updateParts) . " WHERE id = ?";
                
                DB::statement($updateQuery, $bindings);
                return true;
            }
            
            throw $e;
        }
    }

    /**
     * Close NCR WITHOUT NCR (direct close)
     */
    public function closeWithoutNcr(Request $request, $id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            if (!in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
            if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                return response()->json([
                    'success' => false, 
                    'message' => 'You can only close NCR from your department'
                ], 403);
            }
            
            // Use safe update method
            $this->safeUpdateTicket($ticket, [
                'ncr_status' => 'Close - Without NCR',
                'ncr_closed_by' => $user->id,
                'ncr_closed_at' => now()
            ]);

            $ticket->refresh();

            Log::info('NCR Closed Without NCR', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'ticket_id' => $ticket->id,
                'ncr_status' => $ticket->ncr_status
            ]);

            // Add system message
            $feedback = TicketFeedback::firstOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'user_id' => $user->id,
                    'messages' => [],
                    'message_count' => 0,
                ]
            );

            $messages = $feedback->messages ?? [];
            
            $systemMessage = [
                'id' => uniqid('ncr_system_'),
                'message' => 'NCR closed WITHOUT NCR by ' . $user->name,
                'user_id' => $user->id,
                'user_name' => 'System',
                'user_id_card' => null,
                'department' => 'System',
                'type' => 'system',
                'is_approved' => false,
                'attachment_file_name' => null,
                'attachment_file_path' => null,
                'created_at' => now()->toISOString(),
            ];
            
            $messages[] = $systemMessage;
            
            $feedback->update([
                'messages' => $messages,
                'message_count' => count($messages),
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'NCR closed successfully without NCR document'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Close NCR without NCR error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to close NCR: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Close NCR WITH NCR (must upload file)
     */
    public function closeWithNcr(Request $request, $id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            if (!in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
            if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                return response()->json([
                    'success' => false, 
                    'message' => 'You can only close NCR from your department'
                ], 403);
            }
            
            $validated = $request->validate([
                'ncr_file' => 'required|file|max:10240',
                'notes' => 'nullable|string',
            ]);

            $file = $request->file('ncr_file');
            $path = $file->store('ncr/documents', 'public');
            $fileName = $file->getClientOriginalName();
            
            // Update ticket
            $ticket->ncr_status = 'Close - With NCR';
            $ticket->ncr_file_name = $fileName;
            $ticket->ncr_file_path = $path;
            $ticket->ncr_notes = $validated['notes'] ?? null;
            $ticket->ncr_closed_by = $user->id;
            $ticket->ncr_closed_at = now();
            $ticket->save();

            Log::info('NCR Closed With NCR', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'ticket_id' => $ticket->id,
                'ncr_file_name' => $ticket->ncr_file_name
            ]);

            // Add system message
            $feedback = TicketFeedback::firstOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'user_id' => $user->id,
                    'messages' => [],
                    'message_count' => 0,
                ]
            );

            $messages = $feedback->messages ?? [];
            
            $systemMessage = [
                'id' => uniqid('ncr_system_'),
                'message' => 'NCR closed WITH NCR document by ' . $user->name . ($validated['notes'] ? "\nNotes: " . $validated['notes'] : ''),
                'user_id' => $user->id,
                'user_name' => 'System',
                'user_id_card' => null,
                'department' => 'System',
                'type' => 'system',
                'is_approved' => false,
                'attachment_file_name' => $fileName,
                'attachment_file_path' => $path,
                'created_at' => now()->toISOString(),
            ];
            
            $messages[] = $systemMessage;
            
            $feedback->update([
                'messages' => $messages,
                'message_count' => count($messages),
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'NCR closed successfully with NCR document'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Close NCR validation error: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Close NCR with NCR error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to close NCR: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update NCR status (deprecated)
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:Open,Close',
            ]);
            
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            if (!in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Only PPIC & Logistic or Product Development & QA can update NCR status'
                ], 403);
            }
            
            $ticket->update([
                'ncr_status' => $validated['status']
            ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'NCR status updated successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Update NCR status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update NCR status: ' . $e->getMessage()
            ], 500);
        }
    }
}