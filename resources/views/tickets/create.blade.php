@extends('layouts.app')

@section('content')
<!-- Header Section dengan Gradient -->
<div class="page-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Create Ticket Complaint</h2>
                <h5 class="text-white op-7 mb-2">Create a Ticket to enter the Complaint List</h5>
            </div>
        </div>
    </div>
</div>

<!-- Content Section dengan Card yang Overlap -->
<div class="page-inner mt--5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="padding: 40px;">
                    
                    <form id="createForm"  method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-4">
                            <!-- Priority -->
                            <div class="col-12">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <label class="form-label mb-md-0" style="font-weight: 500; font-size: 14px; color: #2c3e50;">
                                            Priority <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <select name="priority" id="prioritySelect" class="form-select" required style="border: 1px solid #d0dce8; border-radius: 6px; padding: 10px 14px; font-size: 14px; background: #f8fafc;">
                                            <option value="" selected>Select Priority</option>
                                            <option value="LOW">LOW</option>
                                            <option value="MEDIUM">MEDIUM</option>
                                            <option value="HIGH">HIGH</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- No. DO - DENGAN FITUR SEARCH -->
                            <div class="col-12">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <label class="form-label mb-md-0" style="font-weight: 500; font-size: 14px; color: #2c3e50;">
                                            No. DO <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <select name="no_do" id="noDo" class="form-select select2-search" required style="width: 100%;">
                                            <option value="">Select Delivery Order</option>
                                        @foreach($allOrders ?? [] as $order)
                                            <option value="{{ $order['order_no'] }}"
                                                data-so="{{ $order['sales_order_no'] }}"
                                                data-customer="{{ $order['account_name'] }}"
                                                data-item="{{ $order['product'] }}">
                                                {{ $order['order_no'] }} - {{ $order['sales_order_no'] }}
                                            </option>
                                        @endforeach

                                        </select>
                                        <div id="doInfo" class="mt-2" style="display: none;">
                                            <small class="text-muted" style="font-size: 12px;">
                                                <i class="fa fa-info-circle"></i> 
                                                SO: <strong id="soNumber" style="color: #2c3e50;"></strong> | 
                                                Customer: <strong id="customerFromDO" style="color: #2c3e50;"></strong>
                                            </small>
                                        </div>
                                        @if(isset($error))
                                            <small class="text-warning d-block mt-2">
                                                <i class="fa fa-exclamation-triangle"></i> {{ $error }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Nama Customer - READ ONLY (TIDAK BISA DIEDIT) -->
                            <div class="col-12">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <label class="form-label mb-md-0" style="font-weight: 500; font-size: 14px; color: #2c3e50;">
                                            Nama Customer <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <input type="text" name="customer_name" id="customerName" class="form-control" required readonly placeholder="Will be auto-filled from DO" style="border: 1px solid #d0dce8; border-radius: 6px; padding: 10px 14px; font-size: 14px; background: #e2e8f0; cursor: not-allowed;">
                                        <small class="text-muted" style="font-size: 12px;">
                                            <i class="fa fa-lock"></i> This field will be automatically filled and cannot be edited
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Nama Barang - DROPDOWN (MULTIPLE ITEMS) -->
                            <div class="col-12">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <label class="form-label mb-md-0" style="font-weight: 500; font-size: 14px; color: #2c3e50;">
                                            Nama Barang <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <select name="item_name" id="itemName" class="form-select" required disabled style="border: 1px solid #d0dce8; border-radius: 6px; padding: 10px 14px; font-size: 14px; background: #f8fafc;">
                                            <option value="">Select item first from DO above</option>
                                        </select>
                                        <small class="text-muted" style="font-size: 12px;">
                                            <i class="fa fa-info-circle"></i> Available items will be shown after selecting a DO
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Complain Group -->
                            <div class="col-12">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <label class="form-label mb-md-0" style="font-weight: 500; font-size: 14px; color: #2c3e50;">
                                            Complaint Group <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <select name="complain_group_id" id="complainGroupSelect" class="form-select" required style="border: 1px solid #d0dce8; border-radius: 6px; padding: 10px 14px; font-size: 14px; background: #f8fafc;">
                                            <option value="">Select Complaint Group</option>
                                            @foreach($complainGroups ?? [] as $cg)
                                                <option value="{{ $cg->id }}" data-department="{{ $cg->department->name ?? '' }}" data-department-id="{{ $cg->department_id ?? '' }}">
                                                    {{ $cg->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="departmentInfo" class="mt-2" style="display: none;">
                                            <small class="text-muted" style="font-size: 12px;">
                                                <i class="fa fa-info-circle"></i> Complain will be sent to department: <strong id="departmentName" style="color: #2c3e50;"></strong>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Isu -->
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label mb-md-0" style="font-weight: 500; font-size: 14px; color: #2c3e50;">
                                            Issue Description
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <textarea name="issue" id="issueText" rows="5" class="form-control" placeholder="Describe the issue in detail..." style="border: 1px solid #d0dce8; border-radius: 6px; padding: 10px 14px; font-size: 14px; background: #f8fafc; resize: vertical;"></textarea>
                                        <small class="text-muted" style="font-size: 12px;">
                                            <i class="fa fa-info-circle"></i> Please provide detailed information about the issue
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Attachments -->
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label mb-md-0" style="font-weight: 500; font-size: 14px; color: #2c3e50;">
                                            Attachments
                                        </label>
                                    </div>
                                    <div class="col-md-9">
                                        <div id="attachmentsWrapper" class="mb-2">
                                            <!-- Attachment fields will be added here dynamically -->
                                        </div>
                                        <button type="button" id="addAttachment" class="btn btn-sm" style="background: transparent; color: #3b82f6; border: 1px solid #3b82f6; border-radius: 6px; padding: 6px 16px; font-size: 13px; font-weight: 500;">
                                            <i class="fa fa-plus me-1"></i> Add Attachment
                                        </button>
                                        <small class="text-muted d-block mt-2" style="font-size: 12px;">
                                            <i class="fa fa-paperclip"></i> Supported formats: Images, PDF, Documents (Max 10MB per file)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mt-5">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ route('tickets.index') }}" class="btn" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 24px; font-size: 14px; font-weight: 500;">
                                        <i class="fa fa-times me-2"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); color: white; border: none; border-radius: 6px; padding: 10px 30px; font-size: 14px; font-weight: 500; box-shadow: 0 2px 8px rgba(34, 197, 94, 0.3);">
                                        <i class="fa fa-check me-2"></i> Submit Ticket
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    /* Header Gradient Style */
    .page-header {
        background: linear-gradient(90deg, #3b82f6 0%, #1e40af 100%);
        padding: 40px 40px 100px 40px;
        color: white;
        position: relative;
    }

    .page-header h2 {
        margin: 0 0 8px 0;
        font-weight: 600;
        font-size: 28px;
        letter-spacing: 0;
    }

    .page-header h5 {
        opacity: 0.9;
        font-size: 14px;
        font-weight: 400;
    }

    /* Page Inner */
    .page-inner {
        padding: 0 40px 40px 40px;
        position: relative;
    }

    .page-inner.mt--5 {
        margin-top: -70px !important;
    }

    /* Card Styling */
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        background: white;
    }

    .card-body {
        padding: 40px;
    }

    /* Form Controls */
    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6 !important;
        background: white !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        outline: none;
    }

    .form-control::placeholder {
        color: #94a3b8;
        font-size: 13px;
    }

    /* Select2 Custom Styling */
    .select2-container--default .select2-selection--single {
        border: 1px solid #d0dce8;
        border-radius: 6px;
        padding: 10px 14px;
        height: auto;
        background: #f8fafc;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #2c3e50;
        font-size: 14px;
        line-height: 1.5;
        padding: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 10px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .select2-dropdown {
        border: 1px solid #d0dce8;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .select2-search--dropdown .select2-search__field {
        border: 1px solid #d0dce8;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
    }

    .select2-results__option {
        padding: 10px 14px;
        font-size: 14px;
    }

    .select2-results__option--highlighted {
        background-color: #3b82f6 !important;
    }

    /* Attachment Row */
    .attachment-row {
        margin-bottom: 12px;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .attachment-row .form-control {
        border: 1px solid #d0dce8;
        border-radius: 6px;
        padding: 10px 14px;
        font-size: 13px;
        background: #f8fafc;
    }

    /* Button Hover Effects */
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }

    #addAttachment:hover {
        background: #3b82f6 !important;
        color: white !important;
    }

    /* Helper Classes */
    .bg-primary-gradient {
        background: linear-gradient(90deg, #3b82f6 0%, #1e40af 100%) !important;
    }

    .op-7 {
        opacity: 0.7;
    }

    .fw-bold {
        font-weight: 600 !important;
    }

    .text-white {
        color: white !important;
    }

    /* Responsive */
    @media (max-width: 767px) {
        .page-inner {
            padding: 0 20px 20px 20px;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .form-label {
            margin-bottom: 8px !important;
        }
    }
</style>

<script>
$(function(){
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }});

    const DRAFT_KEY = 'ticket_form_draft';

    // ========== INITIALIZE SELECT2 FOR NO DO ==========
    $('#noDo').select2({
        placeholder: 'Search and select Delivery Order...',
        allowClear: true,
        width: '100%',
        theme: 'default'
    });

    // ========== NO DO SELECTION - AUTO FILL & LOAD ITEMS ==========
    $('#noDo').on('change', function(){
        const selectedOption = $(this).find('option:selected');
        const noDo = $(this).val();
        const soNumber = selectedOption.data('so');
        const customer = selectedOption.data('customer');
        const itemsData = selectedOption.data('item'); // Bisa berisi multiple items dipisahkan koma
        
        if (noDo && soNumber && customer) {
            // Show DO Info
            $('#soNumber').text(soNumber);
            $('#customerFromDO').text(customer);
            $('#doInfo').slideDown(300);
            
            // Auto-fill customer name (READONLY - tidak bisa diedit)
            $('#customerName').val(customer);
            
            // Enable item dropdown dan populate items
            $('#itemName').prop('disabled', false);
            $('#itemName').html('<option value="">Select Item</option>');
            
            // Parse items (handle multiple items separated by comma or semicolon)
            if (itemsData && itemsData !== 'N/A') {
                const items = itemsData.split(/[,;]/).map(item => item.trim()).filter(item => item);
                
                if (items.length > 0) {
                    items.forEach(function(item) {
                        $('#itemName').append(`<option value="${item}">${item}</option>`);
                    });
                    
                    // Auto-select jika hanya 1 item
                    if (items.length === 1) {
                        $('#itemName').val(items[0]);
                    }
                } else {
                    $('#itemName').append('<option value="">No items available</option>');
                }
            } else {
                $('#itemName').append('<option value="">No items available</option>');
            }
            
            // Highlight effect
            $('#customerName').addClass('border-success').css('background', '#dcfce7');
            $('#itemName').addClass('border-success').css('background', '#f0fdf4');
            
            setTimeout(function() {
                $('#customerName').removeClass('border-success').css('background', '#e2e8f0');
                $('#itemName').removeClass('border-success').css('background', '#f8fafc');
            }, 2000);
        } else {
            $('#doInfo').slideUp(300);
            $('#customerName').val('');
            $('#itemName').html('<option value="">Select item first from DO above</option>').prop('disabled', true);
        }
    });

    // ========== COMPLAIN GROUP SELECTION ==========
    $('#complainGroupSelect').on('change', function(){
        const selectedOption = $(this).find('option:selected');
        const department = selectedOption.data('department');
        const departmentId = selectedOption.data('department-id');
        
        if (department && departmentId) {
            $('#departmentName').text(department);
            $('#departmentInfo').slideDown(300);
        } else {
            $('#departmentInfo').slideUp(300);
        }
    });

    // ========== ATTACHMENT MANAGEMENT ==========
    $('#addAttachment').on('click', function(){
        const attachmentHtml = `
            <div class="attachment-row">
                <div class="d-flex gap-2 align-items-center">
                    <input type="file" name="attachments[]" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-attachment" style="border-radius: 6px; padding: 6px 12px;" title="Remove">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        $('#attachmentsWrapper').append(attachmentHtml);
    });

    $(document).on('click', '.remove-attachment', function(){ 
        $(this).closest('.attachment-row').fadeOut(300, function() {
            $(this).remove();
        });
    });

    // ========== AUTO-SAVE DRAFT TO localStorage ==========
    function saveDraft() {
        const formData = {
            priority: $('#prioritySelect').val(),
            no_do: $('#noDo').val(),
            customer_name: $('#customerName').val(),
            item_name: $('#itemName').val(),
            complain_group_id: $('#complainGroupSelect').val(),
            issue: $('#issueText').val(),
            saved_at: new Date().toISOString()
        };
        
        if (formData.customer_name || formData.issue) {
            localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
        }
    }

    // Auto-save setiap kali ada perubahan input
    $('#prioritySelect, #noDo, #customerName, #itemName, #complainGroupSelect, #issueText').on('change keyup', function(){
        saveDraft();
    });

    // Auto-save secara berkala (setiap 10 detik)
    let autoSaveInterval = setInterval(saveDraft, 10000);

    // ========== LOAD DRAFT FROM localStorage ==========
    function loadDraft() {
        const draft = localStorage.getItem(DRAFT_KEY);
        if (draft) {
            try {
                const data = JSON.parse(draft);
                
                Swal.fire({
                    icon: 'info',
                    title: 'Found a Saved Draft',
                    html: `<p>Last saved: <strong>${new Date(data.saved_at).toLocaleString()}</strong></p><p>Would you like to restore your previous ticket draft?</p>`,
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, Restore',
                    cancelButtonText: 'No, Start Fresh'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (data.priority) $('#prioritySelect').val(data.priority);
                        if (data.no_do) {
                            $('#noDo').val(data.no_do).trigger('change');
                        }
                        if (data.item_name) $('#itemName').val(data.item_name);
                        if (data.complain_group_id) {
                            $('#complainGroupSelect').val(data.complain_group_id);
                            $('#complainGroupSelect').trigger('change');
                        }
                        if (data.issue) $('#issueText').val(data.issue);
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Draft Restored',
                            text: 'Your draft has been restored successfully',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });
                    }
                });
            } catch (e) {
                console.error('Error loading draft:', e);
            }
        }
    }

    // Load draft saat halaman pertama kali dibuka
    loadDraft();

    // ========== FORM SUBMISSION ==========
    $('#createForm').on('submit', function(e){
        e.preventDefault();
        
        // Validation
        const priority = $('#prioritySelect').val();
        const noDo = $('#noDo').val();
        const customerName = $('#customerName').val().trim();
        const itemName = $('#itemName').val();
        const complainGroup = $('#complainGroupSelect').val();
        
        if (!priority || !noDo || !customerName || !itemName || !complainGroup) {
            Swal.fire({
                icon: 'warning',
                title: 'Incomplete Form',
                text: 'Please fill in all required fields: Priority, No. DO, Customer Name, Item Name, and Complaint Group',
                confirmButtonColor: '#3b82f6'
            });
            return;
        }
        
        const fd = new FormData(this);
        
        Swal.fire({
            icon: 'info',
            title: 'Creating Ticket',
            text: 'Please wait...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: "{{ route('tickets.store') }}",
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function(res){
                if (res.success) {
                    // Hapus draft setelah berhasil
                    localStorage.removeItem(DRAFT_KEY);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Ticket created successfully!',
                        confirmButtonColor: '#22c55e'
                    }).then(() => {
                        window.location.href = "{{ route('tickets.index') }}";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: res.message || 'Failed to create ticket',
                        confirmButtonColor: '#3b82f6'
                    });
                }
            },
            error: function(xhr){
                let msg = 'Error creating ticket';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    msg = Object.values(errors).flat().join("\n");
                } else if(xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: msg,
                    confirmButtonColor: '#3b82f6'
                });
            }
        });
    });

    // Stop auto-save saat halaman ditutup
    $(window).on('beforeunload', function(){
        clearInterval(autoSaveInterval);
    });
});
</script>
@endpush