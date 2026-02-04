<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complain Notification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(90deg, #1565c0 0%, #0d47a1 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0 0 5px 0;
            font-size: 24px;
            font-weight: 600;
        }
        .email-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .email-body {
            padding: 30px;
        }
        .notification-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .badge-created {
            background: #e3f2fd;
            color: #1565c0;
        }
        .badge-feedback {
            background: #fff3e0;
            color: #f57c00;
        }
        .badge-approved {
            background: #e8f5e9;
            color: #2e7d32;
        }
        .ticket-info {
            background: #f8f9fa;
            border-left: 4px solid #1565c0;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .ticket-info h3 {
            margin: 0 0 15px 0;
            color: #2c3e50;
            font-size: 18px;
        }
        .info-row {
            display: flex;
            margin-bottom: 12px;
            font-size: 14px;
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
            width: 140px;
            flex-shrink: 0;
        }
        .info-value {
            color: #2c3e50;
            flex: 1;
        }
        .priority-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .priority-high {
            background: #fee;
            color: #e74c3c;
        }
        .priority-medium {
            background: #fff3e0;
            color: #ffa726;
        }
        .priority-low {
            background: #e8f5e9;
            color: #66bb6a;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-open {
            background: #f5f5f5;
            color: #9e9e9e;
        }
        .status-assigned {
            background: #fff3e0;
            color: #ffa726;
        }
        .status-close {
            background: #e8f5e9;
            color: #66bb6a;
        }
        .message-box {
            background: #e3f2fd;
            border-left: 4px solid #1565c0;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .message-box p {
            margin: 5px 0;
            color: #2c3e50;
            line-height: 1.6;
        }
        .message-box .sender {
            font-weight: 600;
            color: #1565c0;
            margin-bottom: 8px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(90deg, #1565c0 0%, #0d47a1 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
        }
        .btn:hover {
            background: linear-gradient(90deg, #0d47a1 0%, #1565c0 100%);
        }
        .email-footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
            border-top: 1px solid #e9ecef;
        }
        .email-footer p {
            margin: 5px 0;
        }
        .alert-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            color: #856404;
        }
        .alert-box i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>🎫 Complain Notification</h1>
            <p>LAI HUB - Complain</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            @if($type === 'created')
                <span class="notification-badge badge-created">📝 NEW COMPLAIN</span>
                <h2 style="color: #2c3e50; margin-top: 10px;">New Complain Has Been Created</h2>
                <p style="color: #6c757d; line-height: 1.6; margin-bottom: 20px;">
                    A new complain has been created by <strong>{{ $ticket->user->name ?? 'Unknown' }}</strong> from Sales & Marketing team and assigned to your department. Please review and provide feedback as soon as possible.
                </p>
                <div class="alert-box">
                    <i>⏰</i> <strong>Action Required:</strong> Please check this complain and provide your feedback.
                </div>
            
            @elseif($type === 'feedback')
                <span class="notification-badge badge-feedback">💬 NEW MESSAGE</span>
                <h2 style="color: #2c3e50; margin-top: 10px;">New Response Received</h2>
                <p style="color: #6c757d; line-height: 1.6; margin-bottom: 20px;">
                    <strong>{{ $additionalData['sender_name'] ?? 'Someone' }}</strong> has sent a new response to this complain.
                </p>
                
                @if(isset($additionalData['message']) && $additionalData['message'] !== '(Attachment only)')
                <div class="message-box">
                    <p class="sender">💬 Message from {{ $additionalData['sender_name'] ?? 'User' }}:</p>
                    <p>{{ $additionalData['message'] }}</p>
                </div>
                @else
                <div class="message-box">
                    <p class="sender">📎 Attachment from {{ $additionalData['sender_name'] ?? 'User' }}</p>
                    <p>A file attachment has been uploaded. Please check the complain for details.</p>
                </div>
                @endif
            
            @elseif($type === 'waiting_approval_asm')
                <span class="notification-badge badge-approved">🟦 WAITING APPROVAL ASM</span>
                <h2 style="color: #2c3e50; margin-top: 10px;">Ticket Waiting Approval by ASM</h2>
                <p style="color: #6c757d; line-height: 1.6; margin-bottom: 20px;">
                    This ticket is now waiting for approval from ASM. Please review the ticket and approve it as soon as possible.
                </p>

                <div class="alert-box">
                    <i>⏰</i> <strong>Action Required:</strong> Please approve this ticket.
                </div>

                <div style="background: #e3f2fd; border-left: 4px solid #1565c0; padding: 15px; border-radius: 8px; margin: 20px 0;">
                    <p style="margin: 0; color: #2c3e50; font-weight: 600;">
                        Ticket currently waiting for approval from ASM.
                    </p>
                </div>
            @endif
            
            @elseif($type === 'approved')
                <span class="notification-badge badge-approved">✅ APPROVED</span>
                <h2 style="color: #2c3e50; margin-top: 10px;">Complain Approved & Closed</h2>
                <p style="color: #6c757d; line-height: 1.6; margin-bottom: 20px;">
                    Great news! This complain has been reviewed and approved by <strong>{{ $additionalData['approved_by'] ?? 'Marketing Team' }}</strong>. The complain is now closed.
                </p>
                <div style="background: #e8f5e9; border-left: 4px solid #4caf50; padding: 15px; border-radius: 8px; margin: 20px 0;">
                    <p style="margin: 0; color: #2e7d32; font-weight: 600;">
                        ✓ Thank you for your contribution in resolving this issue!
                    </p>
                </div>
            @endif

            <!-- Ticket Info -->
            <div class="ticket-info">
                <h3>📋 Complain Details</h3>
                
                <div class="info-row">
                    <span class="info-label">Complain Number:</span>
                    <span class="info-value"><strong>{{ $ticket->ticket_number }}</strong></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Customer Name:</span>
                    <span class="info-value">{{ $ticket->customer_name }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Priority:</span>
                    <span class="info-value">
                        <span class="priority-badge priority-{{ strtolower($ticket->priority) }}">
                            @if($ticket->priority === 'HIGH') 🔴 @elseif($ticket->priority === 'MEDIUM') 🟡 @else 🟢 @endif
                            {{ $ticket->priority }}
                        </span>
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value">
                        <span class="status-badge status-{{ strtolower(str_replace(' ', '', $ticket->status)) }}">
                            {{ $ticket->status }}
                        </span>
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Department:</span>
                    <span class="info-value">{{ $ticket->department->name ?? '-' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Complain Group:</span>
                    <span class="info-value">{{ $ticket->complainGroup->name ?? '-' }}</span>
                </div>
                
                @if($ticket->no_do)
                <div class="info-row">
                    <span class="info-label">No. DO:</span>
                    <span class="info-value">{{ $ticket->no_do }}</span>
                </div>
                @endif
                
                @if($ticket->item_name)
                <div class="info-row">
                    <span class="info-label">Item Name:</span>
                    <span class="info-value">{{ $ticket->item_name }}</span>
                </div>
                @endif
                
                @if($ticket->issue)
                <div class="info-row">
                    <span class="info-label">Issue:</span>
                    <span class="info-value">{{ $ticket->issue }}</span>
                </div>
                @endif
                
                <div class="info-row">
                    <span class="info-label">Created By:</span>
                    <span class="info-value">{{ $ticket->user->name ?? '-' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Created At:</span>
                    <span class="info-value">{{ $ticket->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>

            <!-- Action Button -->
            <div style="text-align: center;">
                <a href="{{ url('/tickets/' . $ticket->id) }}" class="btn">
                    🔗 View Complain Details
                </a>
                <p style="color: #6c757d; font-size: 12px; margin-top: 10px;">
                    Click the button above to view full ticket details and respond
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p><strong>LAI HUB - Complain</strong></p>
            <p>This is an automated email notification. Please do not reply to this message.</p>
            <p>For support, please contact your system administrator.</p>
            <p>© {{ date('Y') }} PT Lautan Air Indonesia. All rights reserved.</p>
        </div>
    </div>
</body>
</html>