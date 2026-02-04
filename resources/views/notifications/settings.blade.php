@extends('layouts.app')

@section('content')
<!-- Header Section dengan Gradient -->
<div class="page-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Email Notification Settings</h2>
                <h5 class="text-white op-7 mb-2">Manage email notifications for {{ Auth::user()->department }}</h5>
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
                    
                    <!-- Filter Section -->
                    <div class="row align-items-center mb-4 g-3">
                        <!-- Search Box (Kiri) -->
                        <div class="col-auto">
                            <div class="search-box-wrapper">
                                <i class="fa fa-search"></i>
                                <input type="text" id="searchUser" class="form-control form-control-sm" placeholder="Search by name or ID card..." style="padding-left: 38px; min-width: 320px;">
                            </div>
                        </div>
                        
                        <!-- Role Filter (untuk PPIC & Logistic) -->
                        @if(Auth::user()->department === 'PPIC & Logistic')
                        <div class="col-auto">
                            <select id="filterRole" class="form-select form-select-sm" style="min-width: 180px;">
                                <option value="">All Roles</option>
                                <option value="delivery">Delivery Team</option>
                                <option value="packaging">Packaging Team</option>
                            </select>
                        </div>
                        @endif
                        
                        <!-- Spacer untuk push ke kanan -->
                        <div class="col"></div>
                        
                        <!-- Bulk Actions (Kanan) -->
                        <div class="col-auto">
                            <button class="btn btn-sm btn-success-custom" onclick="bulkEnableAll()">
                                <i class="fas fa-check-circle"></i> Enable All
                            </button>
                            <button class="btn btn-sm btn-danger-custom" onclick="bulkDisableAll()">
                                <i class="fas fa-times-circle"></i> Disable All
                            </button>
                            <button class="btn btn-sm btn-primary-custom" onclick="saveAllSettings()">
                                <i class="fas fa-save"></i> Save All Changes
                            </button>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="usersTable" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">Name</th>
                                    <th style="width: 20%;">ID Card</th>
                                    <th class="text-center" style="width: 30%;">
                                        <div style="font-weight: 600;">Enable Notifications</div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                                <!-- Data will be loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="empty-state" style="display: none;">
                        <i class="fas fa-users-slash"></i>
                        <h4>No users found</h4>
                        <p>Try adjusting your search or filter criteria</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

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

    .page-inner {
        padding: 0 40px 40px 40px;
        position: relative;
    }

    .page-inner.mt--5 {
        margin-top: -70px !important;
    }

    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        background: white;
    }

    .card-body {
        padding: 30px;
    }

    .search-box-wrapper {
        position: relative;
    }

    .search-box-wrapper i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
        z-index: 1;
    }

    .search-box-wrapper .form-control-sm,
    .form-select-sm {
        border: 1px solid #d0dce8;
        border-radius: 6px;
        padding: 8px 14px;
        font-size: 13px;
        color: #495057;
        height: 38px;
    }

    .search-box-wrapper .form-control-sm {
        padding-left: 38px;
    }

    .search-box-wrapper .form-control-sm:focus,
    .form-select-sm:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
        outline: none;
    }

    .btn-success-custom {
        background: #10b981;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-success-custom:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
    }

    .btn-danger-custom {
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-left: 8px;
    }

    .btn-danger-custom:hover {
        background: #dc2626;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
    }

    .btn-primary-custom {
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-left: 8px;
    }

    .btn-primary-custom:hover {
        background: #1e40af;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3);
    }

    #usersTable thead tr {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }

    #usersTable thead th {
        padding: 16px 20px;
        font-weight: 600;
        color: #2c3e50;
        font-size: 14px;
        border: none;
    }

    #usersTable tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: all 0.2s ease;
        background: white;
    }

    #usersTable tbody tr:hover {
        background-color: #f8f9fa;
    }

    #usersTable tbody td {
        padding: 16px 20px;
        color: #2c3e50;
        font-size: 14px;
        vertical-align: middle;
    }

    .user-name {
        font-weight: 600;
        font-size: 14px;
        color: #1e293b;
    }

    .id-card-badge {
        display: inline-block;
        padding: 4px 12px;
        background: #e0e7ff;
        color: #4338ca;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
    }

    /* Role Badge Styles - UPDATED */
    .role-badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .role-badge.packaging {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .role-badge.delivery {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .role-badge.general {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-checkbox {
        width: 22px;
        height: 22px;
        cursor: pointer;
        accent-color: #3b82f6;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .empty-state h4 {
        margin: 0 0 10px 0;
        font-size: 18px;
        font-weight: 600;
    }

    .empty-state p {
        margin: 0;
        font-size: 14px;
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .loading-overlay.active {
        display: flex !important;
    }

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
</style>

<script>
let usersData = [];
let filteredUsers = [];

// Load users data on page load
$(document).ready(function() {
    console.log('Page loaded, loading users data...');
    loadUsersData();
    
    // Search functionality
    $('#searchUser').on('keyup', function() {
        filterUsers();
    });
    
    // Role filter (untuk PPIC & Logistic)
    $('#filterRole').on('change', function() {
        filterUsers();
    });
});

// Load users data from API
function loadUsersData() {
    showLoading();
    
    $.ajax({
        url: '{{ route('notifications.department-settings') }}',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            console.log('Response received:', response);
            
            if (response.success) {
                usersData = response.users;
                filteredUsers = usersData;
                console.log('Users data loaded:', usersData);
                renderUsersTable(usersData);
            } else {
                console.error('Response not successful:', response);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Failed to load users'
                });
            }
        },
        error: function(xhr) {
            console.error('Load users error:', xhr);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load users data: ' + (xhr.responseJSON?.message || xhr.statusText)
            });
        },
        complete: function() {
            hideLoading();
        }
    });
}

// Render users table with role group info
function renderUsersTable(users) {
    console.log('Rendering table with users:', users);
    
    const tbody = $('#usersTableBody');
    const emptyState = $('#emptyState');
    
    if (!users || users.length === 0) {
        console.log('No users to display');
        tbody.html('');
        emptyState.show();
        return;
    }
    
    emptyState.hide();
    let html = '';
    
    const isDepartmentPPIC = '{{ Auth::user()->department }}' === 'PPIC & Logistic';
    
    users.forEach(user => {
        const isChecked = user.settings.is_active ? 'checked' : '';
        
        // Role badge dengan class yang sesuai
        let roleBadge = '';
        if (isDepartmentPPIC) {
            roleBadge = `<span class="role-badge ${user.role_badge_class}">${user.role_label}</span>`;
        }
        
        html += `
            <tr data-user-id="${user.id}" 
                data-user-name="${user.name.toLowerCase()}" 
                data-user-idcard="${user.id_card.toLowerCase()}"
                data-user-rolegroup="${user.role_group}">
                <td>
                    <div class="user-name">${user.name}</div>
                </td>
                <td>
                    <span class="id-card-badge">${user.id_card}</span>
                </td>
                ${isDepartmentPPIC ? `<td>${roleBadge}</td>` : ''}
                <td>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" 
                               class="custom-checkbox" 
                               data-user-id="${user.id}" 
                               ${isChecked}>
                    </div>
                </td>
            </tr>
        `;
    });
    
    tbody.html(html);
    console.log('Table rendered successfully');
}

// Filter users based on search and role group
function filterUsers() {
    const searchTerm = $('#searchUser').val().toLowerCase();
    const roleFilter = $('#filterRole').val(); // 'delivery', 'packaging', atau ''
    
    filteredUsers = usersData.filter(user => {
        // Match search term
        const matchSearch = user.name.toLowerCase().includes(searchTerm) || 
                          user.id_card.toLowerCase().includes(searchTerm);
        
        // Match role group
        const matchRole = !roleFilter || user.role_group === roleFilter;
        
        return matchSearch && matchRole;
    });
    
    renderUsersTable(filteredUsers);
}

// Bulk enable all notifications
function bulkEnableAll() {
    Swal.fire({
        title: 'Enable All Notifications?',
        text: 'This will enable notifications for all visible users',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Enable All',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Enable only visible checkboxes
            $('#usersTableBody tr:visible .custom-checkbox').prop('checked', true);
            
            Swal.fire({
                icon: 'success',
                title: 'Enabled!',
                text: 'All notifications have been enabled. Click "Save All Changes" to apply.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

// Bulk disable all notifications
function bulkDisableAll() {
    Swal.fire({
        title: 'Disable All Notifications?',
        text: 'This will disable notifications for all visible users',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Disable All',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Disable only visible checkboxes
            $('#usersTableBody tr:visible .custom-checkbox').prop('checked', false);
            
            Swal.fire({
                icon: 'success',
                title: 'Disabled!',
                text: 'All notifications have been disabled. Click "Save All Changes" to apply.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

// Save all settings
function saveAllSettings() {
    const updates = [];
    
    // Collect all user settings
    usersData.forEach(user => {
        const userId = user.id;
        const isActive = $(`.custom-checkbox[data-user-id="${userId}"]`).is(':checked');
        
        const settings = {
            user_id: userId,
            receive_ticket_created: true,
            receive_ticket_feedback: true,
            receive_ticket_approved: true,
            is_active: isActive
        };
        updates.push(settings);
    });
    
    console.log('Saving settings:', updates);
    
    Swal.fire({
        title: 'Save All Changes?',
        text: `This will update notification settings for ${updates.length} users`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Save All',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading();
            
            $.ajax({
                url: '{{ route('notifications.bulk-update') }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: 'application/json',
                data: JSON.stringify({
                    users: updates
                }),
                success: function(response) {
                    console.log('Save response:', response);
                    
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved!',
                            text: response.message || 'All notification settings have been updated successfully',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // Reload data
                        loadUsersData();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to save settings'
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Save settings error:', xhr);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to save notification settings: ' + (xhr.responseJSON?.message || xhr.statusText)
                    });
                },
                complete: function() {
                    hideLoading();
                }
            });
        }
    });
}

// Show/Hide loading
function showLoading() {
    $('#loadingOverlay').addClass('active');
}

function hideLoading() {
    $('#loadingOverlay').removeClass('active');
}
</script>
@endsection