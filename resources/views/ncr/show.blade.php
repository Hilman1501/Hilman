@extends('layouts.app')

@section('content')
<div class="page-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
                <!-- Header -->
                <div style="background: linear-gradient(90deg, #1565c0 0%, #0d47a1 100%); padding: 20px 25px; border-radius: 12px 12px 0 0; color: white;">
                    <h5 style="margin: 0; font-weight: 600;">NCR Details - #{{ $ticket->ticket_number ?? $ticket->id }}</h5>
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

                                <!-- Close NCR Section -->
@if(!isset($ticket->ncr_status) || $ticket->ncr_status === 'Open' || !str_contains($ticket->ncr_status, 'Close'))
<div style="margin-top: 15px; padding: 24px; background: #f8f9fa; border-radius: 10px;">
    <!-- Header with Template Download Button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <h5 style="margin: 0; font-size: 16px; font-weight: 600; color: #1e293b;">Close NCR</h5>
        
        <!-- Download Template Button -->
        <a href="{{ asset('images/FOM NCR.xlsx') }}" 
           download="FOM_NCR_Template.xlsx"
           class="btn btn-sm btn-template-download"
           style="background: linear-gradient(90deg, #0891b2 0%, #0e7490 100%); color: white; border: none; border-radius: 6px; padding: 8px 16px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
            <i class="fas fa-download"></i>
            <span>Download NCR Template</span>
        </a>
    </div>
    
    <p style="color: #6c757d; font-size: 13px; margin-bottom: 20px;">Choose how to close this NCR:</p>
    
    <div class="row g-3">
        <!-- Without NCR -->
        <div class="col-md-6">
            <div class="ncr-option-card" style="background: white; padding: 20px; border-radius: 8px; border: 2px solid #e5e7eb; text-align: center; height: 100%; transition: all 0.3s ease;">
                <div style="width: 60px; height: 60px; margin: 0 auto 16px; border-radius: 50%; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 28px;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h6 style="font-size: 14px; font-weight: 600; color: #1e293b; margin-bottom: 8px;">Without NCR</h6>
                <p style="font-size: 12px; color: #6c757d; margin-bottom: 16px;">Close directly without uploading NCR document</p>
                <button type="button" class="btn btn-outline-danger btn-sm w-100" id="btnWithoutNcr" style="padding: 10px; font-size: 12px; font-weight: 600;">
                    <i class="fas fa-times"></i> Close Without NCR
                </button>
            </div>
        </div>
        
        <!-- With NCR -->
        <div class="col-md-6">
            <div class="ncr-option-card" style="background: white; padding: 20px; border-radius: 8px; border: 2px solid #e5e7eb; text-align: center; height: 100%; transition: all 0.3s ease;">
                <div style="width: 60px; height: 60px; margin: 0 auto 16px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 28px;">
                    <i class="fas fa-file-upload"></i>
                </div>
                <h6 style="font-size: 14px; font-weight: 600; color: #1e293b; margin-bottom: 8px;">With NCR</h6>
                <p style="font-size: 12px; color: #6c757d; margin-bottom: 16px;">Upload NCR document before closing</p>
                <button type="button" class="btn btn-outline-success btn-sm w-100" id="btnWithNcr" style="padding: 10px; font-size: 12px; font-weight: 600;">
                    <i class="fas fa-upload"></i> Close With NCR
                </button>
            </div>
        </div>
    </div>
</div>
@else
<div class="alert alert-info" style="background: #e0f2fe; border: 1px solid #bae6fd; color: #0369a1; padding: 15px; border-radius: 8px; margin-top: 15px;">
    <i class="fas fa-info-circle"></i> This NCR has been closed.
</div>
@endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Close Button at Bottom -->
                <div style="padding: 0 30px 30px 30px;">
                    <button class="btn w-100" id="closeBtn" style="background: linear-gradient(90deg, #6c5ce7 0%, #5f3dc4 100%); color: white; border: none; border-radius: 8px; padding: 14px 28px; font-size: 14px; font-weight: 600;">
                        <i class="fas fa-arrow-left"></i> Back to NCR History
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUploadNcr" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; border: none;">
            <div class="modal-header" style="background: linear-gradient(90deg, #16a34a 0%, #15803d 100%); color: white; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title" style="font-weight: 600;">Close NCR With Document</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUploadNcr" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding: 24px;">
                    <div class="alert alert-info" style="background: #dbeafe; border: 1px solid #bfdbfe; color: #1e40af; padding: 12px; border-radius: 6px; font-size: 13px;">
                        <i class="fas fa-info-circle"></i> Please upload the NCR document to close this NCR.
                    </div>
                    
                    <div class="mb-3">
                        <label for="ncr_file" class="form-label" style="font-weight: 600; color: #1e293b; font-size: 13px;">
                            NCR Document <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               class="form-control" 
                               id="ncr_file" 
                               name="ncr_file" 
                               required
                               style="border: 1px solid #ddd; border-radius: 6px; font-size: 13px;">
                        <small class="text-muted" style="font-size: 11px;">
                            Max 10MB. All file formats supported (Excel, PDF, Word, Images, etc.)
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label" style="font-weight: 600; color: #1e293b; font-size: 13px;">
                            Notes (Optional)
                        </label>
                        <textarea class="form-control" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3" 
                                  placeholder="Add any additional notes..."
                                  style="border: 1px solid #ddd; border-radius: 6px; font-size: 13px;"></textarea>
                    </div>
                    
                    <!-- File Preview (Optional) -->
                    <div id="filePreview" style="display: none; margin-top: 10px; padding: 12px; background: #f8f9fa; border-radius: 6px; border: 1px solid #e0e0e0;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-file" style="font-size: 24px; color: #6c757d;"></i>
                            <div style="flex: 1;">
                                <div id="fileName" style="font-weight: 600; color: #2c3e50; font-size: 13px;"></div>
                                <div id="fileSize" style="color: #6c757d; font-size: 11px;"></div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="removeFile" style="font-size: 11px;">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #e5e7eb; padding: 16px 24px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 6px; font-size: 13px;">Cancel</button>
                    <button type="submit" class="btn btn-success" style="background: linear-gradient(90deg, #16a34a 0%, #15803d 100%); border: none; border-radius: 6px; font-size: 13px; font-weight: 600;">
                        <i class="fas fa-check"></i> Submit & Close NCR
                    </button>
                </div>
            </form>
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
        transition: all 0.3s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .ncr-option-card:hover {
        border-color: #3b82f6 !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        transform: translateY(-2px);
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

    #messagesArea {
        scroll-behavior: smooth;
    }

    .chat-message {
        animation: slideIn 0.3s ease;
    }
    
/* Template Download Button Hover Effect */
.btn[download]:hover {
    background: linear-gradient(90deg, #0e7490 0%, #155e75 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3);
}

/* Info tooltip for template button */
.template-info {
    position: relative;
    display: inline-block;
}

.template-info .tooltip-text {
    visibility: hidden;
    width: 200px;
    background-color: #1e293b;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 8px;
    position: absolute;
    z-index: 1;
    bottom: 125%;
    left: 50%;
    margin-left: -100px;
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 11px;
}

.template-info:hover .tooltip-text {
    visibility: visible;
    opacity: 1;
}

/* Animation for download icon */
@keyframes downloadPulse {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-3px); }
}

.btn[download]:hover i.fa-download {
    animation: downloadPulse 0.6s ease infinite;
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

    // ========== DOWNLOAD ATTACHMENT ==========
    $(document).on('click', '.download-attachment, .message-attachment', function(e){
        e.preventDefault();
        
        const fileName = $(this).data('filename');
        const filePath = $(this).data('path');
        
        const link = document.createElement('a');
        link.href = '/storage/' + filePath;
        link.download = fileName;
        link.target = '_blank';
        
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
        $.get(`/ncr/${ticketId}/messages`, function(res){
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
            // System message - simplified
            if (msg.type === 'system') {
                html += `
                    <div style="text-align: center; margin: 20px 0;">
                        <div style="display: inline-block; background: #F3F4F6; border: 1px solid #E5E7EB; border-radius: 16px; padding: 8px 16px; max-width: 80%;">
                            <p style="font-size: 11px; color: #6B7280; margin: 0; font-style: italic;">
                                ${msg.message}
                            </p>
                `;
                
                // Attachment untuk system message (NCR document)
                if (msg.attachment_file_name && msg.attachment_file_path) {
                    html += `
                        <a href="javascript:void(0);" 
                           class="message-attachment"
                           data-filename="${msg.attachment_file_name}"
                           data-path="${msg.attachment_file_path}"
                           style="display: inline-block; margin-top: 6px; font-size: 11px;">
                            <i class="fa fa-paperclip"></i> ${msg.attachment_file_name}
                        </a>
                    `;
                }
                
                html += `
                        </div>
                    </div>
                `;
                return;
            }
            
            // Regular messages
            let bgColor, borderColor, textColor, flexDir, borderStyle;
            
            if (msg.type === 'ncr_feedback' || msg.department !== 'Sales & Marketing') {
                bgColor = '#E3F2FD';
                borderColor = '#1565C0';
                textColor = '#0D47A1';
                flexDir = '';
                borderStyle = 'border-left: 4px solid ' + borderColor + ';';
            } else {
                bgColor = '#FFF3E0';
                borderColor = '#FF9800';
                textColor = '#E65100';
                flexDir = 'flex-direction: row-reverse;';
                borderStyle = 'border-right: 4px solid ' + borderColor + ';';
            }
            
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

    // ========== CLOSE WITHOUT NCR ==========
    $('#btnWithoutNcr').on('click', function(){
        Swal.fire({
            title: 'Close NCR Without Document?',
            text: 'This will close the NCR without uploading any document',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Close Without NCR',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                const $btn = $('#btnWithoutNcr');
                const originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

                $.ajax({
                    url: `/ncr/${ticketId}/close-without-ncr`,
                    method: 'POST',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'NCR closed successfully without document',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            }).then(() => {
                                window.location.href = '/ncr/history';
                            });
                        } else {
                            $btn.prop('disabled', false).html(originalHtml);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'Failed to close NCR',
                                confirmButtonColor: '#1565c0'
                            });
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html(originalHtml);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Failed to close NCR',
                            confirmButtonColor: '#1565c0'
                        });
                    }
                });
            }
        });
    });

    // ========== BACK BUTTON ==========
    $('#closeBtn').on('click', function(){
        window.location.href = '/ncr/history';
    });

    // ========== OPEN MODAL WITH NCR ==========
    $('#btnWithNcr').on('click', function(){
        $('#modalUploadNcr').modal('show');
    });

    // ========== SUBMIT UPLOAD NCR ==========
    $('#formUploadNcr').on('submit', function(e){
        e.preventDefault();
        
        const file = $('#ncr_file')[0].files.length;
        
        if (!file) {
            Swal.fire({
                icon: 'warning',
                title: 'No File',
                text: 'Please upload NCR document',
                confirmButtonColor: '#1565c0'
            });
            return;
        }
        
        const formData = new FormData(this);
        const $submitBtn = $(this).find('button[type="submit"]');
        const originalHtml = $submitBtn.html();
        $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Uploading...');

        $.ajax({
            url: `/ncr/${ticketId}/close-with-ncr`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#modalUploadNcr').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'NCR closed successfully with document',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then(() => {
                        window.location.href = '/ncr/history';
                    });
                } else {
                    $submitBtn.prop('disabled', false).html(originalHtml);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Failed to close NCR',
                        confirmButtonColor: '#1565c0'
                    });
                }
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).html(originalHtml);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Failed to close NCR',
                    confirmButtonColor: '#1565c0'
                });
            }
        });
    });

    // ========== AUTO-REFRESH CHAT ==========
    let autoRefreshInterval;

    function startAutoRefresh() {
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
        autoRefreshInterval = setInterval(function() {
            loadMessages();
        }, 5000);
    }

    $(window).on('beforeunload', function(){
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
    });

    // Reset modal when hidden
    $('#modalUploadNcr').on('hidden.bs.modal', function(){
        $('#formUploadNcr')[0].reset();
        $('#formUploadNcr button[type="submit"]').prop('disabled', false).html('<i class="fas fa-check"></i> Submit & Close NCR');
    });

    // ========== INITIAL LOAD ==========
    loadMessages();
    
    @if(!isset($ticket->ncr_status) || $ticket->ncr_status === 'Open' || !str_contains($ticket->ncr_status, 'Close'))
    startAutoRefresh();
    @endif

});

$(function(){
    // File input change handler - show preview
    $('#ncr_file').on('change', function(e) {
        const file = e.target.files[0];
        
        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2); // Convert to MB
            const fileName = file.name;
            
            // Check file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: 'File size exceeds 10MB. Please choose a smaller file.',
                    confirmButtonColor: '#1565c0'
                });
                $(this).val(''); // Clear input
                $('#filePreview').hide();
                return;
            }
            
            // Show preview
            $('#fileName').text(fileName);
            $('#fileSize').text(fileSize + ' MB');
            $('#filePreview').show();
            
            // Update icon based on file type
            const ext = fileName.split('.').pop().toLowerCase();
            let iconClass = 'fa-file';
            let iconColor = '#6c757d';
            
            if (['xlsx', 'xls', 'csv'].includes(ext)) {
                iconClass = 'fa-file-excel';
                iconColor = '#1d6f42';
            } else if (['pdf'].includes(ext)) {
                iconClass = 'fa-file-pdf';
                iconColor = '#dc2626';
            } else if (['doc', 'docx'].includes(ext)) {
                iconClass = 'fa-file-word';
                iconColor = '#1565c0';
            } else if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                iconClass = 'fa-file-image';
                iconColor = '#f59e0b';
            }
            
            $('#filePreview i.fa-file').removeClass().addClass('fas ' + iconClass).css('color', iconColor);
        } else {
            $('#filePreview').hide();
        }
    });
    
    // Remove file button
    $('#removeFile').on('click', function() {
        $('#ncr_file').val('');
        $('#filePreview').hide();
    });
    
    // Reset form when modal is closed
    $('#modalUploadNcr').on('hidden.bs.modal', function(){
        $('#formUploadNcr')[0].reset();
        $('#filePreview').hide();
        $('#formUploadNcr button[type="submit"]').prop('disabled', false).html('<i class="fas fa-check"></i> Submit & Close NCR');
    });
});
</script>
@endpush