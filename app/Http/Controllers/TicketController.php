<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketFeedback;
use App\Models\User;
use App\Models\EmailNotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketNotification;

class TicketController extends Controller
{
    /**
     * Helper method untuk get effective department
     * Jika user EDC dan ada session edc_role, gunakan itu
     * Jika tidak, gunakan department asli user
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
        return view('tickets.index');
    }

    public function create()
    {
        try {
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            // Load complain groups - FILTER jika bukan Sales & Marketing
            if ($effectiveDepartment === 'Sales & Marketing') {
                // Sales bisa lihat semua complain groups
                $complainGroups = \App\Models\ComplainGroup::with('department')
                    ->where('is_active', true)
                    ->get();
            } else {
                // Department lain hanya lihat complain group mereka sendiri
                $department = \App\Models\Department::where('name', $effectiveDepartment)->first();
                
                if ($department) {
                    $complainGroups = \App\Models\ComplainGroup::with('department')
                        ->where('is_active', true)
                        ->where('department_id', $department->id)
                        ->get();
                } else {
                    $complainGroups = collect();
                }
            }
            
            $departments = \App\Models\Department::where('is_active', true)->get();
            
            // Load Delivery Orders dari database fg_order
                //  DO (sudah arrived)
                $deliveryOrders = \App\Models\Shipment::with(['dailySo:id,sales_order_no,account_name,product'])
                    ->where('arrived', 1)
                    ->orderByDesc('no_delivery_order')
                    ->get()
                    ->map(function ($do) {
                        return [
                            'order_no'       => $do->no_delivery_order,
                            'sales_order_no' => $do->sales_order_no,
                            'account_name'   => optional($do->dailySo)->account_name ?? 'N/A',
                            'product'        => optional($do->dailySo)->product ?? 'N/A',
                        ];
                    });
                // SO (belum punya DO)
                $usedSo = \App\Models\Shipment::pluck('sales_order_no')->unique();

                $salesOrders = \App\Models\DailySo::whereNotIn('sales_order_no', $usedSo)
                    ->orderByDesc('sales_order_no')
                    ->get()
                    ->map(function ($so) {
                        return [
                            'order_no'       => $so->sales_order_no,
                            'sales_order_no' => $so->sales_order_no,
                            'account_name'   => $so->account_name,
                            'product'        => $so->product,
                        ];
                    });
                //  ALL  (frontend netral)
                $allOrders = $deliveryOrders
                    ->merge($salesOrders)
                    ->sortByDesc('order_no')
                    ->values();

                return view('tickets.create', compact(
                    'complainGroups',
                    'departments',
                    'allOrders'
                ));

        } catch (\Exception $e) {
            \Log::error('Error loading create ticket page: ' . $e->getMessage());
            
            $complainGroups = collect();
            $departments = collect();
            $deliveryOrders = collect();
            
            return view('tickets.create', compact('complainGroups', 'departments', 'deliveryOrders'))
                ->with('error', 'Warning: Could not load delivery orders from external database');
        }
    }

    public function show($id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::find($id);
            
            if (!$ticket) {
                abort(404, 'Ticket not found');
            }

            $ticket->load(['complainGroup', 'department', 'user', 'assignedUser', 'attachments']);

            // Authorization check dengan effective department
            if (in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
                if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                    Log::warning('Unauthorized ticket access attempt', [
                        'user_id' => $user->id,
                        'effective_department' => $effectiveDepartment,
                        'ticket_id' => $ticket->id,
                        'ticket_department_id' => $ticket->department_id
                    ]);
                    abort(403, 'Unauthorized access');
                }
            }
            
            Log::info('Ticket accessed', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'ticket_id' => $ticket->id,
            ]);

            return view('tickets.show', compact('ticket'));

        } catch (\Exception $e) {
            Log::error('Ticket show error: ' . $e->getMessage());
            abort(500, 'Failed to load ticket');
        }
    }

    public function list(Request $request)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $query = Ticket::query()->with(['complainGroup', 'department', 'user']);

            // Filter berdasarkan effective department
            if (in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
                if ($userDepartment) {
                    $query->where('department_id', $userDepartment->id);
                }
                // FILTER OUT ticket dengan status "Close"
                $query->where('status', '!=', 'Close');
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }
            
            if ($request->department) {
                $query->whereHas('department', function($q) use ($request) {
                    $q->where('name', $request->department);
                });
            }
            
            if ($request->priority) {
                $query->where('priority', $request->priority);
            }

            if ($request->date_from) {
                $dateFrom = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date_from)->startOfDay();
                $query->where('created_at', '>=', $dateFrom);
            }

            if ($request->date_to) {
                $dateTo = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date_to)->endOfDay();
                $query->where('created_at', '<=', $dateTo);
            }
            
            $tickets = $query->orderByDesc('created_at')->get();
            
            Log::info('Ticket list query', [
                'user_id' => $user->id,
                'effective_department' => $effectiveDepartment,
                'total_tickets' => $tickets->count(),
            ]);
            
            return response()->json($tickets->map(function($t) {
                $t->calculateTimeToAnswer();
                $formattedTime = $t->formatTimeToAnswer();

                return [
                    'id' => $t->id,
                    'ticket_number' => $t->ticket_number ?? 'N/A',
                    'no_do' => $t->no_do ?? null,
                    'customer_name' => $t->customer_name ?? 'N/A',
                    'item_name' => $t->item_name ?? null,
                    'priority' => $t->priority ?? 'MEDIUM',
                    'status' => $t->status ?? 'Open',
                    'pic' => $t->pic ?? '-',
                    'complain_group' => optional($t->complainGroup)->name ?? '-',
                    'department' => optional($t->department)->name ?? '-',
                    'time_to_answer' => $formattedTime,
                    'created_by_name' => optional($t->user)->name ?? '-',
                    'created_at' => $t->created_at->format('d/m/Y H:i'),
                    'created_at_timestamp' => $t->created_at->timestamp,
                    'first_feedback_at' => $t->first_feedback_at ? $t->first_feedback_at->format('d/m/Y H:i') : null,
                    'last_feedback_at' => $t->last_feedback_at ? $t->last_feedback_at->format('d/m/Y H:i') : null,
                ];
            }));
        } catch (\Exception $e) {
            Log::error('List tickets error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            // Validasi: Hanya Sales & Marketing yang bisa create ticket
            if ($effectiveDepartment !== 'Sales & Marketing') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only Sales & Marketing can create tickets'
                ], 403);
            }
            
            $validated = $request->validate([
                'priority' => 'required|in:LOW,MEDIUM,HIGH',
                'customer_name' => 'required|string|max:255',
                'item_name' => 'nullable|string|max:255',
                'complain_group_id' => 'required|exists:complain_groups,id',
                'no_do' => 'nullable|string|max:100',
                'issue' => 'nullable|string',
                'attachments.*' => 'nullable|file|max:10240',
            ]);

            $complainGroup = \App\Models\ComplainGroup::findOrFail($validated['complain_group_id']);
            
            $departmentId = $complainGroup->department_id;
            
            if (!$departmentId) {
                throw new \Exception('Complain group does not have a valid department');
            }
            
            $ticket = DB::transaction(function () use ($validated, $complainGroup, $departmentId, $request) {
                
                $ticketNumber = $this->generateUniqueTicketNumber();
                
                $ticket = Ticket::create([
                    'user_id' => auth()->id(),
                    'created_by' => auth()->id(),
                    'priority' => $validated['priority'],
                    'customer_name' => $validated['customer_name'],
                    'item_name' => $validated['item_name'] ?? null,
                    'complain_group_id' => $validated['complain_group_id'],
                    'department_id' => $departmentId,
                    'no_do' => $validated['no_do'] ?? null,
                    'issue' => $validated['issue'] ?? null,
                    'status' => 'Open',
                    'ticket_number' => $ticketNumber,
                ]);

                TicketFeedback::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => auth()->id(),
                    'messages' => [],
                    'message_count' => 0,
                ]);

                if ($request->hasFile('attachments')) {
                    foreach ($request->file('attachments') as $file) {
                        $path = $file->store('tickets/attachments', 'public');
                        \App\Models\TicketAttachment::create([
                            'ticket_id' => $ticket->id,
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $path,
                            'file_type' => $file->getClientMimeType(),
                            'file_size' => $file->getSize(),
                            'uploaded_by' => auth()->id(),
                        ]);
                    }
                }
                
                return $ticket;
            });

            $this->sendEmailNotification($ticket, 'created');

            return response()->json([
                'success' => true,
                'message' => 'Ticket created successfully',
                'ticket' => $ticket
            ]);

        } catch (\Exception $e) {
            Log::error('Store ticket error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ticket: ' . $e->getMessage()
            ], 500);
        }
    }

    private function generateUniqueTicketNumber()
    {
        $today = date('Ymd');
        $prefix = 'TKT-' . $today . '-';
        
        $lastTicket = DB::table('tickets')
            ->where('ticket_number', 'LIKE', $prefix . '%')
            ->orderBy('ticket_number', 'desc')
            ->lockForUpdate()
            ->first();
        
        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket->ticket_number, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getMessages($id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            // Authorization check dengan effective department
            if (in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
                if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Unauthorized access'
                    ], 403);
                }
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
            Log::error('Get messages error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load messages: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeReply(Request $request, $id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            if ($ticket->status === 'Close') {
                return response()->json([
                    'success' => false, 
                    'message' => 'This ticket has been closed. No more messages can be sent.'
                ], 403);
            }
            
            $validated = $request->validate([
                'reply' => 'nullable|string',
                'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx',
            ]);

            if (!$request->reply && !$request->hasFile('attachment')) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Please provide a message or attachment'
                ], 400);
            }

            if ($effectiveDepartment !== 'Sales & Marketing') {
                return response()->json([
                    'success' => false, 
                    'message' => 'Only Sales & Marketing can send replies'
                ], 403);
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
                $path = $file->store('tickets/message_attachments', 'public');
                $attachmentFileName = $file->getClientOriginalName();
                $attachmentFilePath = $path;
            }
            
            $newMessage = [
                'id' => uniqid('msg_'),
                'message' => $validated['reply'] ?? '',
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_id_card' => $user->id_card,
                'department' => $effectiveDepartment,
                'type' => 'reply',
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

            $this->sendEmailNotification($ticket, 'reply', [
                'sender_name' => $user->name,
                'message' => $validated['reply'] ?? '(Attachment only)'
            ]);
            
            Log::info('Reply sent', [
                'ticket_id' => $ticket->id,
                'sender_department' => $effectiveDepartment,
                'sender_name' => $user->name
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'Reply sent successfully',
                'data' => $newMessage
            ]);
            
        } catch (\Exception $e) {
            Log::error('Reply error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send reply: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeFeedback(Request $request, $id)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            if ($ticket->status === 'Close') {
                return response()->json([
                    'success' => false, 
                    'message' => 'This ticket has been closed. No more messages can be sent.'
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

            // Authorization check
            if (!in_array($effectiveDepartment, ['Sales & Marketing', 'PPIC & Logistic', 'Product Development & QA'])) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Unauthorized department'
                ], 403);
            }

            // Cek authorization untuk PPIC & PDQA
            if (in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
                if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Unauthorized access'
                    ], 403);
                }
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
                $path = $file->store('tickets/message_attachments', 'public');
                $attachmentFileName = $file->getClientOriginalName();
                $attachmentFilePath = $path;
            }
            
            $messageType = ($effectiveDepartment === 'Sales & Marketing') ? 'reply' : 'feedback';
            
            $newMessage = [
                'id' => uniqid('msg_'),
                'message' => $validated['feedback'] ?? '',
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_id_card' => $user->id_card,
                'department' => $effectiveDepartment,
                'type' => $messageType,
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

            if ($ticket->status === 'Open' && $effectiveDepartment !== 'Sales & Marketing') {
                $ticket->update(['status' => 'Assigned']);
            }

            if ($effectiveDepartment !== 'Sales & Marketing') {
                $ticket->calculateTimeToAnswer();
            }

            // Send email
            if ($effectiveDepartment === 'Sales & Marketing') {
                $this->sendEmailNotification($ticket, 'reply', [
                    'sender_name' => $user->name,
                    'message' => $validated['feedback'] ?? '(Attachment only)'
                ]);
            } else {
                $this->sendEmailNotification($ticket, 'feedback', [
                    'sender_name' => $user->name,
                    'message' => $validated['feedback'] ?? '(Attachment only)'
                ]);
            }

            return response()->json([
                'success' => true, 
                'message' => $messageType === 'reply' ? 'Reply sent successfully' : 'Feedback sent successfully',
                'data' => $newMessage
            ]);
            
        } catch (\Exception $e) {
            Log::error('Feedback error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit feedback: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:Open,Assigned,Close',
            ]);
            
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            $ticket = Ticket::findOrFail($id);
            
            if (in_array($effectiveDepartment, ['PPIC & Logistic', 'Product Development & QA'])) {
                $userDepartment = \App\Models\Department::where('name', $effectiveDepartment)->first();
                if ($userDepartment && $ticket->department_id != $userDepartment->id) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Unauthorized access'
                    ], 403);
                }
            }
            
            $ticket->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true, 
                'ticket' => $ticket
            ]);
            
        } catch (\Exception $e) {
            Log::error('Update status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            if ($effectiveDepartment !== 'Sales & Marketing') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only Sales & Marketing can delete tickets'
                ], 403);
            }
            
            $ticket = Ticket::findOrFail($id);
            
            if ($ticket->attachments && $ticket->attachments->count() > 0) {
                foreach ($ticket->attachments as $attachment) {
                    if (file_exists(storage_path('app/public/'.$attachment->file_path))) {
                        unlink(storage_path('app/public/'.$attachment->file_path));
                    }
                    $attachment->delete();
                }
            }
            
            TicketFeedback::where('ticket_id', $ticket->id)->delete();
            
            $ticket->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Ticket deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Delete ticket error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete ticket: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approveFeedback(Request $request, $ticketId, $feedbackId)
    {
        try {
            $user = auth()->user();
            $effectiveDepartment = $this->getEffectiveDepartment();
            
            if ($effectiveDepartment !== 'Sales & Marketing') {
                return response()->json([
                    'success' => false, 
                    'message' => 'Only Sales & Marketing can approve feedback'
                ], 403);
            }

            $ticket = Ticket::findOrFail($ticketId);
            $feedback = TicketFeedback::where('ticket_id', $ticketId)->first();
            
            if (!$feedback) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Feedback not found'
                ], 404);
            }

            $messages = $feedback->messages ?? [];
            
            $messageFound = false;
            foreach ($messages as &$msg) {
                if ($msg['id'] === $feedbackId) {
                    $msg['is_approved'] = true;
                    $msg['approved_by'] = $user->id;
                    $msg['approved_by_name'] = $user->name;
                    $msg['approved_at'] = now()->toISOString();
                    $messageFound = true;
                    break;
                }
            }
            
            if (!$messageFound) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Message not found'
                ], 404);
            }
            
            $feedback->update(['messages' => $messages]);
            // $ticket->update(['status' => 'Close']);
            $ticket->update([
                'status' => 'Waiting Approval ASM'
            ]);

            $this->sendEmailNotification($ticket, 'waiting_approval_asm', [
                'approved_by' => $user->name
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'Feedback approved successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Approve feedback error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve feedback: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteAttachment($id)
    {
        try {
            $attachment = \App\Models\TicketAttachment::findOrFail($id);
            
            if (file_exists(storage_path('app/public/'.$attachment->file_path))) {
                unlink(storage_path('app/public/'.$attachment->file_path));
            }
            
            $attachment->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Attachment deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Delete attachment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete attachment: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getAsmSpvUsers(string $departmentName)
    {
        return DB::connection('shared')
            ->table('users')
            ->where('role', 'spv_sales')
            ->where('department', $departmentName)
            ->whereNotNull('email')
            ->get();
    }

    private function sendEmailNotification($ticket, $type, $additionalData = [])
    {
        try {
            $ticket->load(['complainGroup', 'department', 'user']);
            
            $testEmail = 'dummyvendor1122@gmail.com';
            
            switch($type) {
                case 'created':
                    $departmentUsers = $this->getEligibleUsers($ticket->department->name, 'created');
                    
                    foreach ($departmentUsers as $deptUser) {
                        if ($deptUser->email) {
                            Mail::to($deptUser->email)->send(new TicketNotification($ticket, 'created'));
                        }
                    }
                    
                    if ($testEmail) {
                        Mail::to($testEmail)->send(new TicketNotification($ticket, 'created'));
                    }
                    
                    Log::info('Ticket created email sent', [
                        'ticket_id' => $ticket->id, 
                        'type' => 'created',
                        'department' => $ticket->department->name,
                        'recipients_count' => count($departmentUsers)
                    ]);
                    break;
                    
                case 'feedback':
                    if ($ticket->user && $ticket->user->email) {
                        $creatorSettings = $ticket->user->emailNotificationSetting;
                        
                        if (!$creatorSettings || $creatorSettings->shouldReceiveEmail('feedback')) {
                            Mail::to($ticket->user->email)->send(new TicketNotification($ticket, 'feedback', $additionalData));
                            
                            Log::info('Feedback email sent to creator', [
                                'ticket_id' => $ticket->id,
                                'creator_id' => $ticket->user->id,
                                'creator_email' => $ticket->user->email
                            ]);
                        }
                        
                        if ($testEmail) {
                            Mail::to($testEmail)->send(new TicketNotification($ticket, 'feedback', $additionalData));
                        }
                    }
                    break;
                    
                case 'reply':
                    $departmentUsers = $this->getEligibleUsers($ticket->department->name, 'feedback');
                    
                    foreach ($departmentUsers as $deptUser) {
                        if ($deptUser->email) {
                            Mail::to($deptUser->email)->send(new TicketNotification($ticket, 'feedback', $additionalData));
                        }
                    }
                    
                    if ($testEmail) {
                        Mail::to($testEmail)->send(new TicketNotification($ticket, 'feedback', $additionalData));
                    }
                    
                    Log::info('Reply email sent to department', [
                        'ticket_id' => $ticket->id,
                        'type' => 'reply',
                        'department' => $ticket->department->name,
                        'recipients_count' => count($departmentUsers)
                    ]);
                    break;
                    
                case 'approved':
                    if ($ticket->user && $ticket->user->email) {
                        $creatorSettings = $ticket->user->emailNotificationSetting;
                        if (!$creatorSettings || $creatorSettings->shouldReceiveEmail('approved')) {
                            Mail::to($ticket->user->email)->send(new TicketNotification($ticket, 'approved', $additionalData));
                        }
                    }
                    
                    $departmentUsers = $this->getEligibleUsers($ticket->department->name, 'approved');
                    
                    foreach ($departmentUsers as $deptUser) {
                        if ($deptUser->email) {
                            Mail::to($deptUser->email)->send(new TicketNotification($ticket, 'approved', $additionalData));
                        }
                    }
                    
                    if ($testEmail) {
                        Mail::to($testEmail)->send(new TicketNotification($ticket, 'approved', $additionalData));
                    }
                    
                    Log::info('Approval email sent', [
                        'ticket_id' => $ticket->id,
                        'type' => 'approved',
                        'department' => $ticket->department->name,
                        'recipients_count' => count($departmentUsers) + 1
                    ]);
                    break;

                case 'waiting_approval_asm':
                    $spvUsers = $this->getAsmSpvUsers($ticket->department->name);

                    foreach ($spvUsers as $spv) {
                        Mail::to($spv->email)->send(
                            new TicketNotification($ticket, 'waiting_approval_asm')
                        );
                    }

                    // test email (optional)
                    if ($testEmail) {
                        Mail::to($testEmail)->send(
                            new TicketNotification($ticket, 'waiting_approval_asm')
                        );
                    }

                    Log::info('ASM approval email sent to SPV', [
                        'ticket_id' => $ticket->id,
                        'type' => 'waiting_approval_asm',
                        'department' => $ticket->department->name,
                        'recipients' => $spvUsers->pluck('email'),
                    ]);

                    break;
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to send email notification', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'type' => $type
            ]);
        }
    }

    private function getEligibleUsers($department, $notificationType)
    {
        Log::info('Getting eligible users', [
            'department' => $department,
            'notification_type' => $notificationType
        ]);
        
        $allUsers = User::where('department', $department)
            ->with('roles')
            ->get();
        
        Log::info('Found users before filtering', [
            'total_users' => $allUsers->count()
        ]);
        
        $eligibleUsers = $allUsers->filter(function($user) use ($notificationType) {
            $settings = EmailNotificationSetting::where('user_id', $user->id)->first();
            
            if (!$settings) {
                Log::info('User without settings - default enabled', [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]);
                return true;
            }
            
            if (!$settings->is_active) {
                Log::info('User notification disabled', [
                    'user_id' => $user->id,
                    'name' => $user->name
                ]);
                return false;
            }
            
            $shouldReceive = false;
            switch($notificationType) {
                case 'created':
                    $shouldReceive = $settings->receive_ticket_created;
                    break;
                case 'feedback':
                case 'reply':
                    $shouldReceive = $settings->receive_ticket_feedback;
                    break;
                case 'approved':
                    $shouldReceive = $settings->receive_ticket_approved;
                    break;
            }
            
            Log::info('User notification check', [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'notification_type' => $notificationType,
                'should_receive' => $shouldReceive
            ]);
            
            return $shouldReceive;
        });
        
        Log::info('Eligible users result', [
            'total_eligible' => $eligibleUsers->count(),
            'users' => $eligibleUsers->map(function($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email
                ];
            })->toArray()
        ]);
        
        return $eligibleUsers;
    }


    protected function checkUserRoleDept($user)
    {
        if (! $user) {
            abort(403, 'Unauthorized');
        }

        $role = strtolower(trim((string) ($user->role ?? '')));

        // khusus ASM / manager
        if (! str_starts_with($role, 'spv_')) {
            abort(403, 'Unauthorized');
        }

        return true;
    }

    protected function getUserDeptApprovalIds($userId)
    {
        return DB::connection('shared')
            ->table('user_department_approvals')
            ->where('user_id', $userId)
            ->pluck('department_approval_id')
            ->toArray();
    }


    public function waitingApprovalAsm()
    {
        // ambil department user
        $currentDept = auth()->user()->department;

        // proteksi backend (WAJIB, jangan cuma sidebar)
        if ($currentDept !== 'Sales & Marketing') {
            abort(403, 'Unauthorized');
        }

        $tickets = Ticket::where('status', 'Waiting Approval ASM')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('tickets.waiting_approval', compact('tickets'));
    }

    protected function validateAsmApproval(Ticket $ticket, User $user)
    {
        Log::info('ASM VALIDATION - START', [
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'user_department' => $user->department,
        ]);

        if ($user->department !== 'Sales & Marketing') {
            Log::warning('ASM VALIDATION FAILED - DEPARTMENT MISMATCH');
            abort(403, 'Invalid department');
        }

        // ✅ FIX DI SINI
        $creator = User::find($ticket->created_by);

        if (! $creator) {
            Log::warning('ASM VALIDATION FAILED - CREATOR NOT FOUND', [
                'created_by' => $ticket->created_by,
            ]);
            abort(403, 'Creator not found');
        }

        $asmApprovalIds     = $this->getUserDeptApprovalIds($user->id);
        $creatorApprovalIds = $this->getUserDeptApprovalIds($creator->id);

        $intersection = array_values(
            array_intersect($asmApprovalIds, $creatorApprovalIds)
        );

        Log::info('ASM VALIDATION - INTERSECTION', [
            'intersection' => $intersection,
        ]);

        if (empty($intersection)) {
            Log::warning('ASM VALIDATION FAILED - NO MATCHING APPROVAL');
            abort(403, 'No matching approval');
        }

        Log::info('ASM VALIDATION - PASSED ✅', [
            'ticket_id' => $ticket->id,
        ]);
    }

    public function approveTicketAsm($id)
    {
        $user = auth()->user();

        Log::info('ASM APPROVE - START', [
            'ticket_id' => $id,
            'user_id' => $user->id,
            'user_role' => $user->role,
            'user_department' => $user->department,
        ]);

        try {
            $this->checkUserRoleDept($user);

            $ticket = Ticket::findOrFail($id);

            Log::info('ASM APPROVE - TICKET FOUND', [
                'ticket_id' => $ticket->id,
                'current_status' => $ticket->status,
            ]);

            // VALIDASI UTAMA
            $this->validateAsmApproval($ticket, $user);

            $ticket->status = 'Close';
            $ticket->save();
            $this->sendEmailNotification($ticket, 'approved');

            Log::info('ASM APPROVE - SUCCESS', [
                'ticket_id' => $ticket->id,
                'approved_by' => $user->id,
                'new_status' => 'Close',
            ]);

            return redirect()->back()->with('success', 'Ticket berhasil di-approve');

        } catch (\Throwable $e) {

            Log::error('ASM APPROVE - FAILED', [
                'ticket_id' => $id,
                'user_id' => $user->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            abort(403, 'Gagal approve ticket');
        }
    }

    public function rejectTicketAsm($id)
    {
        $user = auth()->user();

        Log::info('ASM REJECT - START', [
            'ticket_id' => $id,
            'user_id' => $user->id,
            'user_role' => $user->role,
            'user_department' => $user->department,
        ]);

        try {
            $this->checkUserRoleDept($user);

            $ticket = Ticket::findOrFail($id);

            Log::info('ASM REJECT - TICKET FOUND', [
                'ticket_id' => $ticket->id,
                'current_status' => $ticket->status,
            ]);

            // VALIDASI YANG SAMA
            $this->validateAsmApproval($ticket, $user);

            $ticket->status = 'Assigned';
            $ticket->save();

            Log::info('ASM REJECT - SUCCESS', [
                'ticket_id' => $ticket->id,
                'rejected_by' => $user->id,
                'new_status' => 'Assigned',
            ]);

            return redirect()->back()->with('success', 'Ticket berhasil di-reject');

        } catch (\Throwable $e) {

            Log::error('ASM REJECT - FAILED', [
                'ticket_id' => $id,
                'user_id' => $user->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            abort(403, 'Gagal reject ticket');
        }
    }
}