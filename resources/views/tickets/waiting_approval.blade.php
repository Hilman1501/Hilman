@extends('layouts.app')

@section('content')
<!-- Header -->
<div class="page-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Waiting Approval ASM</h2>
                <h5 class="text-white op-7 mb-2">Tickets waiting for ASM approval</h5>
            </div>
        </div>
    </div>
</div>

<!-- Content -->
<div class="page-inner mt--5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">

                    <!-- Filters -->
                    <div class="row align-items-center mb-4 g-3">
                        <div class="col-auto">
                            <select id="filter-priority" class="form-select form-select-sm" style="min-width:150px">
                                <option value="">All Priority</option>
                                <option value="HIGH">HIGH</option>
                                <option value="MEDIUM">MEDIUM</option>
                                <option value="LOW">LOW</option>
                            </select>
                        </div>

                        <div class="col-auto">
                            <button type="button" class="btn btn-sm" id="btn-date-filter"
                                style="background:#3b82f6;color:#fff;border:none;border-radius:6px;padding:8px 16px;">
                                <i class="fa fa-calendar me-1"></i>Date Range
                            </button>
                        </div>

                        <div class="col"></div>

                        <div class="col-auto">
                            <div id="datatable-controls" class="d-flex align-items-center gap-3"></div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0" id="ticketsTable">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width:100px;">Action</th>
                                    <th class="text-center" style="width:130px;">Status</th>
                                    <th class="text-center" style="width:120px;">Priority</th>
                                    <th>No. DO</th>
                                    <th>Customer</th>
                                    <th>Nama Barang</th>
                                    <th>Complaint Group</th>
                                    <th>Created By</th>
                                    <th class="text-center" style="width:130px;">Created Date</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Date Filter Modal -->
<div class="modal fade" id="modalDateFilter" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filter by Date</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">From</label>
                    <input type="date" class="form-control" id="modalDateFrom">
                </div>
                <div class="mb-3">
                    <label class="form-label">To</label>
                    <input type="date" class="form-control" id="modalDateTo">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" id="btn-reset-dates">Reset</button>
                <button class="btn btn-primary btn-sm" id="btn-apply-dates">Apply</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

    /* Page Inner with Negative Margin for Overlap Effect */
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
        padding: 30px;
    }

    /* Form Select Styling */
    .form-select-sm {
        border: 1px solid #d0dce8;
        border-radius: 6px;
        padding: 8px 32px 8px 12px;
        font-size: 13px;
        color: #495057;
        height: 38px;
        background-position: right 8px center;
    }

    .form-select-sm:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
    }

    /* DataTables Custom Styling */
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #d0dce8 !important;
        border-radius: 6px !important;
        padding: 6px 32px 6px 10px !important;
        font-size: 13px !important;
        min-width: 65px !important;
        height: 38px !important;
        background-position: calc(100% - 8px) center !important;
    }
    
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #d0dce8;
        border-radius: 6px;
        padding: 8px 14px;
        font-size: 13px;
        width: 250px;
        height: 38px;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 6px;
        padding: 6px 12px;
        margin: 0 2px;
        font-size: 13px;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(90deg, #3b82f6 0%, #1e40af 100%) !important;
        color: white !important;
        border: none !important;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #eff6ff !important;
        color: #3b82f6 !important;
        border: 1px solid #3b82f6 !important;
    }
    
    /* Table Styling */
    #ticketsTable thead tr {
        background: #f8f9fa;
    }

    #ticketsTable thead th {
        padding: 14px 16px;
        font-weight: 600;
        color: #2c3e50;
        font-size: 13px;
        border: none;
        border-bottom: 2px solid #dee2e6 !important;
    }
    
    #ticketsTable tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: all 0.2s ease;
        background: white;
    }
    
    #ticketsTable tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateX(2px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    #ticketsTable tbody td {
        padding: 16px 16px;
        color: #2c3e50;
        font-size: 13px;
        vertical-align: middle;
    }
    
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
        font-size: 13px;
        color: #495057;
        font-weight: 500;
    }
    
    .btn-detail {
        transition: all 0.2s ease;
        background: transparent;
        border: none;
        color: #3b82f6;
        font-size: 20px;
        padding: 0;
        cursor: pointer;
    }
    
    .btn-detail:hover {
        transform: scale(1.2);
        color: #1e40af !important;
    }

    /* Badge Styling */
    .badge {
        font-weight: 500;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Gradient Helper Classes */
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

    #btn-date-filter:hover {
        background: #1e40af !important;
    }
</style>

<script>
$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    let table;
    let filterDateFrom = '';
    let filterDateTo = '';

    function statusBadge(status) {
        return '<span class="badge bg-warning text-dark">Waiting Approval ASM</span>';
    }

    function priorityBadge(p) {
        return `<strong>${p ?? '-'}</strong>`;
    }

    function loadTickets() {
        $.get("{{ route('tickets.list') }}", {
            status: 'Waiting Approval ASM',
            priority: $('#filter-priority').val(),
            date_from: filterDateFrom,
            date_to: filterDateTo
        }, function (data) {

            if (table) table.destroy();

            table = $('#ticketsTable').DataTable({
                data: data,
                columns: [
                    {
                        data: 'id',
                        className: 'text-center',
                        orderable: false,
                        render: id => `
                            <button class="btn btn-sm btn-approve text-success me-2" data-id="${id}">
                                <i class="fa fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-reject text-danger" data-id="${id}">
                                <i class="fa fa-times"></i>
                            </button>`
                    },
                    { data: 'status', className:'text-center', render: statusBadge },
                    { data: 'priority', className:'text-center', render: priorityBadge },
                    { data: 'no_do', defaultContent:'-' },
                    { data: 'customer_name' },
                    { data: 'item_name', defaultContent:'-' },
                    { data: 'complain_group', defaultContent:'-' },
                    { data: 'created_by_name', defaultContent:'-' },
                    { data: 'created_at', className:'text-center' }
                ],
                order: [[8, 'desc']],
                pageLength: 10,
                dom: "<'row'<'col-sm-12'tr>>" +
                     "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>"
            });
        });
    }

    loadTickets();

    $('#filter-priority').change(loadTickets);

    // APPROVE TICKET
    $(document).on('click', '.btn-approve', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Approve Ticket?',
            text: 'Ticket will be closed after approval.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Approve',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(`/tickets/${id}/approve-asm`)
                    .done(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Approved!',
                            text: 'Ticket has been approved successfully.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadTickets();
                    })
                    .fail((xhr) => {
                        Swal.fire('Error', xhr.responseJSON?.message ?? 'Unauthorized', 'error');
                    });
            }
        });
    });

    // REJECT TICKET
    $(document).on('click', '.btn-reject', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Reject Ticket?',
            text: 'Ticket status will be reverted to Assigned.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Reject',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(`/tickets/${id}/reject-asm`)
                    .done(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Rejected!',
                            text: 'Ticket has been rejected.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadTickets();
                    })
                    .fail((xhr) => {
                        Swal.fire('Error', xhr.responseJSON?.message ?? 'Unauthorized', 'error');
                    });
            }
        });
    });

    // Date filter
    $('#btn-date-filter').click(() => new bootstrap.Modal('#modalDateFilter').show());
    $('#btn-apply-dates').click(() => {
        filterDateFrom = $('#modalDateFrom').val();
        filterDateTo = $('#modalDateTo').val();
        loadTickets();
        bootstrap.Modal.getInstance('#modalDateFilter').hide();
    });
    $('#btn-reset-dates').click(() => {
        filterDateFrom = '';
        filterDateTo = '';
        loadTickets();
        bootstrap.Modal.getInstance('#modalDateFilter').hide();
    });
});
</script>
@endpush