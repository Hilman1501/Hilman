@extends('layouts.app')

@section('content')
<div class="page-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
                <!-- Header -->
                <div style="background: linear-gradient(90deg, #1565c0 0%, #0d47a1 100%); padding: 20px 25px; border-radius: 12px 12px 0 0; color: white;">
                    <h5 style="margin: 0; font-weight: 600;">Ticket Details - #{{ $ticket->ticket_number ?? $ticket->id }}</h5>
                </div>

                <!-- Content -->
                <div style="padding: 30px;">
                    <div class="row">
                        <!-- Full Width Column -->
                        <div class="col-md-12">
                            <!-- Priority, No DO, Created By, Created Date - 4 Kolom Grid -->
<div class="row mb-4">
    <div class="col-md-3">
        <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 5px; display: block;">Priority</label>
        <div style="background: #f5f5f5; padding: 12px 15px; border-radius: 6px; color: #2c3e50; font-weight: 500;">
            {{ $ticket->priority ?? 'MEDIUM' }}
        </div>
    </div>
    <div class="col-md-3">
        <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 5px; display: block;">No. DO</label>
        <div style="background: #f5f5f5; padding: 12px 15px; border-radius: 6px; color: #2c3e50; font-weight: 500;">
            {{ $ticket->no_do ?? '-' }}
        </div>
    </div>
    <!-- CREATED BY - BARU -->
    <div class="col-md-3">
        <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 5px; display: block;">
            <i class="fas fa-user" style="margin-right: 4px;"></i> Created By
        </label>
        <div style="background: #f5f5f5; padding: 12px 15px; border-radius: 6px; color: #2c3e50; font-weight: 500;">
            {{ $ticket->user->name ?? '-' }}
        </div>
    </div>
    <!-- CREATED DATE - BARU -->
    <div class="col-md-3">
        <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 5px; display: block;">
            <i class="fas fa-calendar-alt" style="margin-right: 4px;"></i> Created Date
        </label>
        <div style="background: #f5f5f5; padding: 12px 15px; border-radius: 6px; color: #2c3e50; font-weight: 500;">
            {{ $ticket->created_at->format('d/m/Y H:i') }}
        </div>
    </div>
</div>

                            <!-- Customer & Item -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 5px; display: block;">Nama Customer</label>
                                    <div style="background: #f5f5f5; padding: 12px 15px; border-radius: 6px; color: #2c3e50;">
                                        {{ $ticket->customer_name ?? '-' }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 5px; display: block;">Nama Barang</label>
                                    <div style="background: #f5f5f5; padding: 12px 15px; border-radius: 6px; color: #2c3e50;">
                                        {{ $ticket->item_name ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Issue -->
                            <div class="mb-4">
                                <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 5px; display: block;">Issue</label>
                                <div style="background: #f5f5f5; padding: 12px 15px; border-radius: 6px; color: #2c3e50; min-height: 100px;">
                                    {{ $ticket->issue ?? '-' }}
                                </div>
                            </div>

                            <!-- Attachments -->
                            <div class="mb-4">
                                <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 8px; display: block;">Initial Attachments</label>
                                @if($ticket->attachments && $ticket->attachments->count() > 0)
                                    <ul style="list-style: none; padding: 0; margin: 0;">
                                        @foreach($ticket->attachments as $attachment)
                                            <li style="margin-bottom: 8px;">
                                                <a href="javascript:void(0);" 
                                                   class="download-attachment" 
                                                   data-id="{{ $attachment->id }}"
                                                   data-filename="{{ $attachment->file_name }}"
                                                   data-path="{{ $attachment->file_path }}"
                                                   style="color: #0066cc; text-decoration: none; font-size: 13px; cursor: pointer;">
                                                    📎 {{ $attachment->file_name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p style="color: #6c757d; font-size: 13px; margin: 0;">No Attachments</p>
                                @endif
                            </div>

                            <!-- DISCUSSION CHAT -->
                            <div class="mb-4">
                                <label style="color: #6c757d; font-size: 12px; font-weight: 500; margin-bottom: 8px; display: block;">
                                    💬 Discussion with: <strong>{{ $ticket->department->name ?? '-' }}</strong>
                                </label>

                                <!-- Chat Container -->
                                <div id="chatContainer" style="background: #ffffff; border: 2px solid #e0e0e0; border-radius: 10px; padding: 0; min-height: 300px; max-height: 500px; overflow-y: auto; margin-bottom: 15px; display: flex; flex-direction: column;">
                                    <!-- Messages Area -->
                                    <div id="messagesArea" style="flex: 1; padding: 20px; overflow-y: auto;">
                                        <!-- Messages akan di-load via AJAX -->
                                        <div style="text-align: center; color: #999; padding: 60px 20px;">
                                            <div style="font-size: 48px; margin-bottom: 10px;">💬</div>
                                            <p style="margin: 0; font-size: 14px; font-weight: 500;">Loading messages...</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Input Area -->
                                <div id="chatInputArea" style="background: white; border: 2px solid #e0e0e0; border-radius: 10px; padding: 15px; margin-bottom: 15px;">
                                    <textarea id="chatInput" class="form-control" rows="3" placeholder="Type your message here..." 
                                              style="border: 1px solid #ddd; border-radius: 8px; font-size: 13px; margin-bottom: 10px; resize: none; padding: 12px;"></textarea>
                                    
                                    <!-- Attachment Section -->
                                    <div id="attachmentPreviewArea" style="margin-bottom: 10px; display: none;">
                                        <div style="background: #f8f9fa; border: 1px dashed #dee2e6; border-radius: 6px; padding: 10px;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <i class="fa fa-paperclip" style="color: #6c757d;"></i>
                                                <span id="attachmentFileName" style="font-size: 12px; color: #495057; flex: 1;"></span>
                                                <button type="button" id="removeAttachmentBtn" class="btn btn-sm btn-outline-danger" style="padding: 2px 8px; font-size: 11px;">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <small style="color: #6c757d; font-size: 11px;">
                                                <i class="fa fa-info-circle"></i> Press Enter to send, Ctrl+Enter for new line
                                            </small>
                                            <label for="messageAttachment" class="btn btn-sm" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 5px 12px; margin: 0; cursor: pointer; font-size: 12px;">
                                                <i class="fa fa-paperclip"></i> Attach
                                            </label>
                                            <input type="file" id="messageAttachment" style="display: none;" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">
                                        </div>
                                        <button class="btn" id="sendMessageBtn" style="background: linear-gradient(90deg, #1565c0 0%, #0d47a1 100%); color: white; border: none; border-radius: 8px; padding: 10px 24px; font-size: 13px; font-weight: 600;">
                                            <i class="fa fa-paper-plane"></i> Send
                                        </button>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div id="actionButtons" style="display: flex; gap: 15px; justify-content: flex-end; align-items: center;">
                                    <button class="btn" id="closeBtn" style="background: linear-gradient(90deg, #6c5ce7 0%, #5f3dc4 100%); color: white; border: none; border-radius: 25px; padding: 12px 28px; font-size: 13px; font-weight: 600;">
                                        Close
                                    </button>
                                    
                                    {{-- Button Approve - HANYA untuk pembuat ticket (creator) dari Sales & Marketing --}}
                                    @if(Auth::user()->id == $ticket->created_by && Auth::user()->department === 'Sales & Marketing')
                                        <button class="btn" id="approveFeedbackBtn" style="background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%); color: white; border: none; border-radius: 25px; padding: 12px 28px; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                                            <i class="fa fa-check-circle"></i> Approve
                                        </button>
                                    @elseif(!in_array(Auth::user()->department, ['Product Development & QA', 'PPIC & Logistic', 'Sales & Marketing']))
                                        <button class="btn" id="updateStatusStickyBtn" style="background: linear-gradient(90deg, #6c5ce7 0%, #5f3dc4 100%); color: white; border: none; border-radius: 25px; padding: 12px 28px; font-size: 13px; font-weight: 600;">
                                            Update Status
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .page-inner {
        padding: 20px 40px 100px 40px;
    }

    .card {
        background: white;
    }

    .btn {
        border-radius: 6px;
        font-size: 12px;
        padding: 8px 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .form-control, .form-select {
        border: 1px solid #ddd !important;
        border-radius: 6px !important;
        font-size: 12px !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: #1565c0 !important;
        box-shadow: 0 0 0 0.2rem rgba(21, 101, 192, 0.25) !important;
    }

    #actionButtons {
        margin-top: 15px;
    }

    #messagesArea {
        scroll-behavior: smooth;
    }

    .chat-message {
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #chatInput:focus {
        outline: none;
        border-color: #1565c0 !important;
        box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1) !important;
    }

    .typing-indicator {
        display: flex;
        gap: 4px;
        padding: 8px 12px;
    }

    .typing-indicator span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1565c0;
        animation: typing 1.4s infinite;
    }

    .typing-indicator span:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-indicator span:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes typing {
        0%, 60%, 100% {
            transform: translateY(0);
            opacity: 0.5;
        }
        30% {
            transform: translateY(-10px);
            opacity: 1;
        }
    }

    .download-attachment:hover {
        text-decoration: underline !important;
        color: #0052a3 !important;
    }

    .message-attachment {
        display: inline-block;
        background: #e3f2fd;
        padding: 6px 12px;
        border-radius: 6px;
        margin-top: 8px;
        font-size: 12px;
        color: #1565c0;
        text-decoration: none;
        transition: all 0.2s;
    }

    .message-attachment:hover {
        background: #bbdefb;
        text-decoration: none;
        transform: translateX(2px);
    }
</style>

<script>
$(function(){
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }});

    const ticketId = {{ $ticket->id }};
    const userDepartment = '{{ Auth::user()->department }}';
    const isMarketing = userDepartment === 'Sales & Marketing';
    
    let selectedFile = null;

    // ========== ATTACHMENT HANDLER ==========
    $('#messageAttachment').on('change', function(e){
        const file = e.target.files[0];
        if (file) {
            // Validasi ukuran file (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: 'File size must be less than 10MB',
                    confirmButtonColor: '#1565c0'
                });
                $(this).val('');
                return;
            }
            
            selectedFile = file;
            $('#attachmentFileName').text(file.name);
            $('#attachmentPreviewArea').slideDown(200);
        }
    });

    $('#removeAttachmentBtn').on('click', function(){
        selectedFile = null;
        $('#messageAttachment').val('');
        $('#attachmentPreviewArea').slideUp(200);
    });

    // ========== DOWNLOAD ATTACHMENT WITH ORIGINAL FILENAME ==========
    $(document).on('click', '.download-attachment, .message-attachment', function(e){
        e.preventDefault();
        
        const fileName = $(this).data('filename');
        const filePath = $(this).data('path');
        
        // Create temporary anchor element
        const link = document.createElement('a');
        link.href = '/storage/' + filePath;
        link.download = fileName;
        link.target = '_blank';
        
        // Trigger download
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });

    // ========== AUTO SCROLL ==========
    function scrollToBottom() {
        const messagesArea = $('#messagesArea');
        messagesArea.scrollTop(messagesArea[0].scrollHeight);
    }

    // ========== LOAD MESSAGES ==========
    let lastMessageCount = 0;

    function loadMessages() {
        $.get(`/tickets/${ticketId}/messages`, function(res){
            if (res.success) {
                const currentCount = res.messages ? res.messages.length : 0;
                
                if (currentCount !== lastMessageCount) {
                    updateMessagesUI(res.messages);
                    lastMessageCount = currentCount;
                    setTimeout(scrollToBottom, 100);
                }
            }
        }).fail(function(xhr){
            console.error('Failed to load messages:', xhr);
            $('#messagesArea').html(`
                <div style="text-align: center; color: #e74c3c; padding: 60px 20px;">
                    <div style="font-size: 48px; margin-bottom: 10px;">⚠️</div>
                    <p style="margin: 0; font-size: 14px; font-weight: 500;">Failed to load messages</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #bbb;">Please refresh the page</p>
                </div>
            `);
        });
    }

    // ========== UPDATE MESSAGES UI ==========
    function updateMessagesUI(messages) {
        if (!messages || messages.length === 0) {
            $('#messagesArea').html(`
                <div style="text-align: center; color: #999; padding: 60px 20px;">
                    <div style="font-size: 48px; margin-bottom: 10px;">💬</div>
                    <p style="margin: 0; font-size: 14px; font-weight: 500;">No discussion yet</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #bbb;">Start the conversation below</p>
                </div>
            `);
            return;
        }

        let html = '';
        messages.forEach(function(msg){
            const isReply = msg.type === 'reply' || msg.department === 'Sales & Marketing';
            const bgColor = isReply ? '#FFF3E0' : '#E3F2FD';
            const borderColor = isReply ? '#FF9800' : '#1565C0';
            const textColor = isReply ? '#E65100' : '#0D47A1';
            const flexDir = isReply ? 'flex-direction: row-reverse;' : '';
            const borderStyle = isReply ? 'border-left: none; border-right: 4px solid ' + borderColor + ';' : 'border-left: 4px solid ' + borderColor + ';';
            
            // Attachment rendering
            let attachmentHtml = '';
            if (msg.attachment_file_name && msg.attachment_file_path) {
                attachmentHtml = `
                    <a href="javascript:void(0);" 
                       class="message-attachment"
                       data-filename="${msg.attachment_file_name}"
                       data-path="${msg.attachment_file_path}">
                        <i class="fa fa-paperclip"></i> ${msg.attachment_file_name}
                    </a>
                `;
            }
            
            html += `
                <div class="chat-message" style="margin-bottom: 15px; display: flex; gap: 12px; ${flexDir}">
                    <div style="flex-shrink: 0;">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: ${borderColor}; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 14px; text-transform: uppercase;">
                            ${msg.user_name.substring(0, 1)}
                        </div>
                    </div>
                    <div style="flex-grow: 1; max-width: 70%;">
                        <div style="background: ${bgColor}; padding: 12px 16px; border-radius: 12px; ${borderStyle}">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <p style="font-size: 12px; color: ${textColor}; margin: 0; font-weight: 700;">
                                    ${msg.user_name}
                                    ${msg.user_id_card ? '<span style="opacity: 0.7;">(' + msg.user_id_card + ')</span>' : ''}
                                </p>
                                <p style="font-size: 10px; color: #6c757d; margin: 0;">
                                    ${msg.created_at}
                                </p>
                            </div>
                            <p style="font-size: 13px; color: #2c3e50; margin: 0; line-height: 1.5; word-wrap: break-word; white-space: pre-wrap;">
                                ${msg.message}
                            </p>
                            ${attachmentHtml}
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#messagesArea').html(html);
    }

    // ========== SEND MESSAGE ==========
    function sendMessage() {
        const message = $('#chatInput').val().trim();
        if (!message && !selectedFile) {
            Swal.fire({
                icon: 'warning',
                title: 'Empty Message',
                text: 'Please type a message or attach a file before sending',
                confirmButtonColor: '#1565c0'
            });
            return;
        }

        const url = isMarketing ? `/tickets/${ticketId}/reply` : `/tickets/${ticketId}/feedback`;
        
        // Use FormData for file upload
        const formData = new FormData();
        if (isMarketing) {
            formData.append('reply', message);
        } else {
            formData.append('feedback', message);
        }
        
        if (selectedFile) {
            formData.append('attachment', selectedFile);
        }

        const $btn = $('#sendMessageBtn');
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                if (res.success) {
                    $('#chatInput').val('');
                    selectedFile = null;
                    $('#messageAttachment').val('');
                    $('#attachmentPreviewArea').slideUp(200);
                    setTimeout(loadMessages, 300);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: res.message || 'Failed to send message',
                        confirmButtonColor: '#1565c0'
                    });
                }
            },
            error: function(xhr){
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Failed to send message',
                    confirmButtonColor: '#1565c0'
                });
            },
            complete: function(){
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
    }

    $('#sendMessageBtn').on('click', sendMessage);

    // ========== KEYBOARD SHORTCUTS ==========
    $('#chatInput').on('keydown', function(e){
        if (e.key === 'Enter' && !e.shiftKey && !e.ctrlKey && !e.metaKey) {
            e.preventDefault();
            sendMessage();
        }
        else if ((e.shiftKey || e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            const textarea = this;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            textarea.value = text.substring(0, start) + '\n' + text.substring(end);
            textarea.selectionStart = textarea.selectionEnd = start + 1;
        }
    });

    // ========== AUTO-REFRESH CHAT ==========
    let autoRefreshInterval;
    let isUserTyping = false;

    function startAutoRefresh() {
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
        autoRefreshInterval = setInterval(function() {
            if (!isUserTyping) {
                loadMessages();
            }
        }, 5000);
    }

    // ========== TYPING DETECTION ==========
    $('#chatInput').on('input', function(){
        isUserTyping = true;
        clearTimeout(window.typingTimeout);
        
        window.typingTimeout = setTimeout(function(){
            isUserTyping = false;
        }, 3000);
    });

    $(window).on('beforeunload', function(){
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
    });

    // ========== APPROVE FEEDBACK (Marketing Only) ==========
    $('#approveFeedbackBtn').on('click', function(){
        $.get(`/tickets/${ticketId}/messages`, function(res){
            if (res.success && res.messages.length > 0) {
                const feedbackMessages = res.messages.filter(msg => msg.type === 'feedback');
                
                if (feedbackMessages.length > 0) {
                    const latestFeedback = feedbackMessages[feedbackMessages.length - 1];
                    
                    Swal.fire({
                        icon: 'question',
                        title: 'Approve Feedback?',
                        html: `<p>Approve feedback from <strong>${latestFeedback.user_name}</strong>?</p>`,
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, Approve',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            approveFeedback(latestFeedback.id);
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Feedback',
                        text: 'There is no feedback to approve yet',
                        confirmButtonColor: '#1565c0'
                    });
                }
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'No Messages',
                    text: 'No messages found',
                    confirmButtonColor: '#1565c0'
                });
            }
        });
    });

    // ========== FUNCTION: APPROVE FEEDBACK ==========
    function approveFeedback(feedbackId){
        const $approveBtn = $('#approveFeedbackBtn');
        const originalHtml = $approveBtn.html();
        $approveBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Approving...');

        $.ajax({
            url: `/tickets/${ticketId}/feedbacks/${feedbackId}/approve`,
            method: 'POST',
            success: function(res){
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Approved!',
                        text: 'Feedback approved successfully',
                        timer: 1500,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then(() => {
                        window.location.href = '/tickets';
                    });
                } else {
                    $approveBtn.prop('disabled', false).html(originalHtml);
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: res.message || 'Failed to approve feedback',
                        confirmButtonColor: '#1565c0'
                    });
                }
            },
            error: function(xhr){
                $approveBtn.prop('disabled', false).html(originalHtml);
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: xhr.responseJSON?.message || 'Failed to approve feedback',
                    confirmButtonColor: '#1565c0'
                });
            }
        });
    }

    // ========== UPDATE STATUS ==========
    $('#updateStatusStickyBtn').on('click', function(){
        Swal.fire({
            icon: 'question',
            title: 'Update Status',
            html: `
                <div style="text-align: left;">
                    <label style="font-weight: 600; color: #2c3e50; display: block; margin-bottom: 10px;">Select new status:</label>
                    <select id="statusSelect" class="form-select" style="border: 1px solid #ddd; border-radius: 6px; padding: 10px;">
                        <option value="">Choose Status</option>
                        <option value="Open">Open</option>
                        <option value="Assigned">Assigned</option>
                        <option value="Close">Close</option>
                    </select>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#6c5ce7',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Update',
            cancelButtonText: 'Cancel',
            didOpen: function() {
                document.getElementById('statusSelect').focus();
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const status = document.getElementById('statusSelect').value;
                if (status) {
                    updateStatus(status);
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Status',
                        text: 'Please select a status',
                        confirmButtonColor: '#1565c0'
                    });
                }
            }
        });
    });

    function updateStatus(status){
        $.ajax({
            url: `/tickets/${ticketId}/status`,
            method: 'PUT',
            data: { status: status },
            success: function(res){
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        text: `Status updated to ${status}`,
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr){
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: xhr.responseJSON?.message || 'Failed to update status',
                    confirmButtonColor: '#1565c0'
                });
            }
        });
    }

    // ========== BACK BUTTON ==========
    $('#closeBtn').on('click', function(){
        window.location.href = '/tickets';
    });

    // ========== INITIAL LOAD ==========
    loadMessages();
    startAutoRefresh();

});
</script>
@endpush