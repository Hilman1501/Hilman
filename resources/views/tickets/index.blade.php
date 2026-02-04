@extends('layouts.app')

@section('content')
<!-- Header Section dengan Gradient -->
<div class="page-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">List Ticket Complaint</h2>
                <h5 class="text-white op-7 mb-2">List of Complaint Tickets</h5>
            </div>
        </div>
    </div>
</div>

<!-- Content Section dengan Card yang Overlap -->
<div class="page-inner mt--5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    
                    <!-- Baris 1: Filter Department, Status, Priority, Date (Kiri) + Show entries & Search (Kanan) -->
                    <div class="row align-items-center mb-4 g-3">
                        <!-- Filter Section (Kiri) -->
                        @if(!in_array(auth()->user()->department, ['PPIC & Logistic', 'Product Development & QA']))
                        <div class="col-auto">
                            <select id="filter-department" class="form-select form-select-sm" style="min-width: 180px;">
                                <option value="">All Departments</option>
                            </select>
                        </div>
                        @endif
                        <div class="col-auto">
                            <select id="filter-status" class="form-select form-select-sm" style="min-width: 150px;">
                                <option value="">All Status</option>
                                <option value="Open">Open</option>
                                <option value="Assigned">Assigned</option>
                                @if(!in_array(auth()->user()->department, ['PPIC & Logistic', 'Product Development & QA']))
                                <option value="Close">Close</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-auto">
                            <select id="filter-priority" class="form-select form-select-sm" style="min-width: 150px;">
                                <option value="">All Priority</option>
                                <option value="HIGH">HIGH</option>
                                <option value="MEDIUM">MEDIUM</option>
                                <option value="LOW">LOW</option>
                            </select>
                        </div>

                        <!-- Date Filter Button -->
                        <div class="col-auto">
                            <button type="button" class="btn btn-sm" id="btn-date-filter" style="background: #3b82f6; color: white; border: none; border-radius: 6px; padding: 8px 16px; font-size: 13px; cursor: pointer;">
                                <i class="fa fa-calendar" style="margin-right: 6px;"></i> Date Range
                            </button>
                        </div>
                        
                        <!-- Spacer untuk push ke kanan -->
                        <div class="col"></div>
                        
                        <!-- DataTable Controls (Kanan) -->
                        <div class="col-auto">
                            <div id="datatable-controls" style="display: flex; align-items: center; gap: 15px;"></div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0" id="ticketsTable" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 80px;">Detail</th>
                                    <th class="text-center" style="width: 120px;">Status</th>
                                    <th class="text-center" style="width: 120px;">Priority</th>
                                    <th>No. DO</th>
                                    <th>Customer</th>
                                    <th>Nama Barang</th>
                                    <th>Complaint Group</th>
                                    <th>Created By</th> <!-- BARU -->
                                    <th class="text-center" style="width: 130px;">Created Date</th> <!-- BARU -->
                                    <th class="text-center" style="width: 150px;">Time To Finish</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Date Filter -->
<div class="modal fade" id="modalDateFilter" tabindex="-1" aria-labelledby="modalDateFilterLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDateFilterLabel">Filter by Date Range</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="modalDateFrom" class="form-label" style="font-size: 13px; font-weight: 500;">From Date</label>
                    <input type="date" class="form-control" id="modalDateFrom" style="font-size: 13px;">
                </div>
                <div class="mb-3">
                    <label for="modalDateTo" class="form-label" style="font-size: 13px; font-weight: 500;">To Date</label>
                    <input type="date" class="form-control" id="modalDateTo" style="font-size: 13px;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" id="btn-reset-dates" style="font-size: 13px;">Reset</button>
                <button type="button" class="btn btn-primary btn-sm" id="btn-apply-dates" style="background: #3b82f6; border: none; font-size: 13px;">Apply</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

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
$(function(){
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }});

    let allTickets = [];
    let allDepartments = [];
    let table;
    let filterDateFrom = '';
    let filterDateTo = '';

    function statusBadge(status) {
        if (!status) return '';
        const s = status.toLowerCase();
        if (s === 'assigned') return '<span class="badge" style="background:#ff9800;color:#fff;">Assigned</span>';
        if (s === 'close' || s === 'closed') return '<span class="badge" style="background:#28C73F;color:#fff;">Close</span>';
        if (s === 'open') return '<span class="badge" style="background:#F25F5C;color:#fff;">Open</span>';
        return '<span class="badge" style="background:#9e9e9e;color:#fff;">'+status+'</span>';
    }

    function priorityBadge(priority) {
        if (!priority) return '';
        const p = priority.toUpperCase();
        if (p === 'HIGH') return '<span style="font-weight: 700; color: #2c3e50; font-size: 13px;">HIGH</span>';
        if (p === 'MEDIUM') return '<span style="font-weight: 700; color: #2c3e50; font-size: 13px;">MEDIUM</span>';
        if (p === 'LOW') return '<span style="font-weight: 700; color: #2c3e50; font-size: 13px;">LOW</span>';
        return '<span style="font-weight: 700; color: #2c3e50; font-size: 13px;">'+priority+'</span>';
    }

    function loadTickets(keepDepartmentList = false) {
        const status = $('#filter-status').val();
        const department = $('#filter-department').length ? $('#filter-department').val() : '';
        const priority = $('#filter-priority').val();

        $.get("{{ route('tickets.list') }}", { 
            status: status, 
            department: department,
            priority: priority,
            date_from: filterDateFrom,
            date_to: filterDateTo
        }, function(data) {
            allTickets = data;
            
            if (!keepDepartmentList || allDepartments.length === 0) {
                $.get("{{ route('tickets.list') }}", {}, function(allData) {
                    allDepartments = [...new Set(allData.map(t => t.department).filter(Boolean))];
                    populateDepartmentFilter();
                });
            }
            
            if (table) {
                table.destroy();
            }

            table = $('#ticketsTable').DataTable({
                data: allTickets,
                columns: [
                    {
                        data: 'id',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data) {
                            return '<button class="btn btn-sm btn-detail" data-id="'+data+'"><i class="fa fa-eye"></i></button>';
                        }
                    },
                    {
                        data: 'status',
                        className: 'text-center',
                        render: function(data) {
                            return statusBadge(data);
                        }
                    },
                    {
                        data: 'priority',
                        className: 'text-center',
                        render: function(data) {
                            return priorityBadge(data);
                        }
                    },
                    { 
            data: 'no_do', // BARU
            defaultContent: '<span style="color: #9e9e9e;">-</span>',
            render: function(data) {
                return data ? '<span style="color: #495057;">'+data+'</span>' : '<span style="color: #9e9e9e;">-</span>';
            }
        },
                    { 
                        data: 'customer_name',
                        render: function(data) {
                            return '<span style="font-weight: 500; color: #2c3e50;">'+data+'</span>';
                        }
                    },
                    { 
            data: 'item_name', // BARU
            defaultContent: '<span style="color: #9e9e9e;">-</span>',
            render: function(data) {
                return data ? '<span style="color: #495057;">'+data+'</span>' : '<span style="color: #9e9e9e;">-</span>';
            }
        },
                    { 
                        data: 'complain_group',
                        defaultContent: '-',
                        render: function(data) {
                            return '<span style="color: #495057;">'+data+'</span>';
                        }
                    },
                    { 
            data: 'created_by_name', // BARU
            defaultContent: '<span style="color: #9e9e9e;">-</span>',
            render: function(data) {
                return data ? '<span style="font-weight: 500; color: #2c3e50;">'+data+'</span>' : '<span style="color: #9e9e9e;">-</span>';
            }
        },
        { 
    data: 'created_at',
    className: 'text-center',
    render: function(data, type, row) {
        if (type === 'sort' || type === 'type') {
            return row.created_at_timestamp;
        }
        return '<span style="color: #495057; font-size: 12px;">'+data+'</span>';
    }
},
                    { 
                        data: 'time_to_answer',
                        className: 'text-center',
                        defaultContent: '<span style="color: #9e9e9e;">JJ/MM/DD</span>',
                        render: function(data) {
                            return data ? '<span style="color: #495057;">'+data+'</span>' : '<span style="color: #9e9e9e;">JJ/MM/DD</span>';
                        }
                    }
                ],
                language: {
                    emptyTable: 'No tickets available',
                    zeroRecords: 'No matching tickets found',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoEmpty: 'Showing 0 to 0 of 0 entries',
                    infoFiltered: '(filtered from _MAX_ total entries)',
                    search: 'Search:',
                    lengthMenu: 'Show _MENU_ entries',
                    paginate: { 
                        first: '«', 
                        last: '»', 
                        next: '›', 
                        previous: '‹' 
                    }
                },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[8, 'desc']],
                dom: "<'row'<'col-sm-12'tr>>" +
                     "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
                initComplete: function() {
                    const lengthHtml = '<div class="dataTables_length" style="display: inline-block;">' +
                        '<label style="display: flex; align-items: center; gap: 8px; margin: 0;">' +
                        '<span style="font-size: 13px; color: #495057; font-weight: 500;">Show</span>' +
                        '<select class="form-select form-select-sm" id="customLength">' +
                        '<option value="10">10</option>' +
                        '<option value="25">25</option>' +
                        '<option value="50">50</option>' +
                        '<option value="100">100</option>' +
                        '</select>' +
                        '<span style="font-size: 13px; color: #495057; font-weight: 500;">entries</span>' +
                        '</label>' +
                        '</div>';
                    
                    const searchHtml = '<div class="dataTables_filter" style="display: inline-block;">' +
                        '<label style="display: flex; align-items: center; gap: 8px; margin: 0;">' +
                        '<span style="font-size: 13px; color: #495057; font-weight: 500;">Search:</span>' +
                        '<input type="search" class="form-control" id="customSearch" placeholder="">' +
                        '</label>' +
                        '</div>';
                    
                    $('#datatable-controls').html(lengthHtml + searchHtml);
                    
                    $('#customLength').on('change', function() {
                        table.page.len($(this).val()).draw();
                    });
                    
                    $('#customSearch').on('keyup', function() {
                        table.search($(this).val()).draw();
                    });
                }
            });
        }).fail(function(){
            alert('Error loading tickets');
        });
    }

    function populateDepartmentFilter() {
        const $dept = $('#filter-department');
        if ($dept.length === 0) return;
        
        const currentVal = $dept.val();
        $dept.html('<option value="">All Departments</option>');
        
        allDepartments.forEach(d => {
            $dept.append('<option value="'+d+'">'+d+'</option>');
        });
        
        $dept.val(currentVal);
    }

    // Initial load
    loadTickets();

    // Filter change events
    $('#filter-status, #filter-priority').on('change', function() {
        loadTickets();
    });

    // Event listener untuk department (jika ada)
    $(document).on('change', '#filter-department', function() {
        loadTickets();
    });

    // Date Filter Modal
    $('#btn-date-filter').on('click', function() {
        $('#modalDateFrom').val(filterDateFrom);
        $('#modalDateTo').val(filterDateTo);
        let modal = new bootstrap.Modal(document.getElementById('modalDateFilter'));
        modal.show();
    });

    // Apply dates
    $('#btn-apply-dates').on('click', function() {
        filterDateFrom = $('#modalDateFrom').val();
        filterDateTo = $('#modalDateTo').val();
        let modal = bootstrap.Modal.getInstance(document.getElementById('modalDateFilter'));
        modal.hide();
        loadTickets();
    });

    // Reset dates
    $('#btn-reset-dates').on('click', function() {
        $('#modalDateFrom').val('');
        $('#modalDateTo').val('');
        filterDateFrom = '';
        filterDateTo = '';
        loadTickets();
        let modal = bootstrap.Modal.getInstance(document.getElementById('modalDateFilter'));
        modal.hide();
    });

    // Detail button click
    $(document).on('click', '.btn-detail', function(){
        const id = $(this).data('id');
        window.location.href = '/tickets/' + id;
    });
});
</script>
@endpush