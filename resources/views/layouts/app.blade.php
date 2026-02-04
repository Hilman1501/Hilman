<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Complain - PT Lautan Air Indonesia</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f5f7fa;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 2px 0 8px rgba(0,0,0,0.04);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        /* Logo Section */
        .sidebar .logo-section {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            background: linear-gradient(135deg, #7ec8ff 0%, #5eb5f5 100%);
            position: relative;
            transition: all 0.3s ease;
        }

        .sidebar .logo-section .logo-content {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
        }

        .sidebar.collapsed {
            width: 80px;
            transition: width 0.3s ease;
        }

        .sidebar.collapsed .logo-section .logo-icon {
            opacity: 0;
            transform: scale(0.8);
            visibility: hidden;
        }

        .sidebar .logo-section .logo-icon {
            width: 200px;
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .sidebar .logo-section .logo-icon img {
            width: 80%;
            height: auto;
            object-fit: contain;
        }

        .sidebar .logo-section .logo-text {
            color: #1e3a5f;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.2;
        }

        .sidebar .toggle-btn {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.3);
            border: none;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .sidebar .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }

        .sidebar .toggle-btn i {
            color: white;
            font-size: 16px;
        }

        /* User Info in Sidebar */
        .sidebar .user-info {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            background: #ffffff;
        }

        .sidebar .user-info .user-header {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 0;
            border-radius: 0;
            transition: all 0.2s;
            margin-bottom: 12px;
        }

        .sidebar .user-info .user-avatar {
            width: 38px;
            height: 38px;
            background: #e0f2fe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .sidebar .user-info .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar .user-info .user-details h6 {
            margin: 0 0 2px 0;
            font-weight: 600;
            font-size: 13px;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar .user-info .user-details small {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar .user-info .user-header .caret {
            color: #cbd5e1;
            font-size: 10px;
            transition: transform 0.2s;
            margin-left: auto;
        }

        .sidebar .user-info .user-header[aria-expanded="true"] .caret {
            transform: rotate(180deg);
        }

        .sidebar .user-info .collapse-menu {
            padding-left: 0;
            margin-top: 0;
        }

        .sidebar .user-info .collapse-menu a {
            display: block;
            padding: 8px 0;
            color: #64748b;
            font-size: 12px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .sidebar .user-info .collapse-menu a:hover {
            color: #1e40af;
        }

        .sidebar .user-info .collapse-menu a i {
            margin-right: 8px;
            font-size: 11px;
        }

        .sidebar .user-info .user-details {
            flex: 1;
            min-width: 0;
        }

        .sidebar .user-info .collapse-menu {
            margin-top: 8px;
            padding-left: 57px;
        }

        .sidebar .user-info .collapse-menu a {
            display: block;
            padding: 8px 12px;
            color: #64748b;
            font-size: 13px;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .sidebar .user-info .collapse-menu a:hover {
            background: #e0f2fe;
            color: #1e40af;
        }

        .sidebar .user-info .collapse-menu a i {
            margin-right: 8px;
            font-size: 12px;
        }

        /* EDC Department Switch */
        .edc-switch-section {
    background: #ffffff;
    margin: 15px 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    overflow: hidden;
}

.edc-switch-header {
    padding: 16px 18px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e5e7eb;
    transition: background-color 0.2s;
}

.edc-switch-header:hover {
    background-color: #f8fafc;
}

.edc-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.edc-title {
    font-size: 13px;
    font-weight: 700;
    color: #1e293b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.edc-current {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

.edc-caret {
    color: #94a3b8;
    transition: transform 0.3s;
    font-size: 13px;
}

.edc-switch-header[aria-expanded="true"] .edc-caret {
    transform: rotate(180deg);
}

.edc-department-list {
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.edc-dept-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border: 1px solid #e5e7eb;
    background: #ffffff;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 13px;
    color: #475569;
    font-weight: 500;
    width: 100%;
    text-align: left;
}

.edc-dept-btn:hover {
    background: #eff6ff;
    border-color: #3b82f6;
    color: #1e40af;
    transform: translateX(4px);
}

.edc-dept-btn.active {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-color: #3b82f6;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
}

.edc-dept-btn i {
    font-size: 15px;
    width: 22px;
    text-align: center;
}

.edc-dept-btn span {
    font-weight: 600;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .edc-switch-section {
        margin: 10px 15px;
    }
    
    .edc-switch-header {
        padding: 14px 16px;
    }
    
    .edc-department-list {
        padding: 10px;
    }
    
    .edc-dept-btn {
        padding: 11px 14px;
        font-size: 12px;
    }
}

        /* Navigation Menu */
        .sidebar-nav {
            padding: 20px 16px;
        }

        .sidebar-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav ul li {
            margin-bottom: 6px;
            position: relative;
        }

        .sidebar-nav ul li a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #64748b;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar-nav ul li a i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav ul li a:hover {
            background: #e0f2fe;
            color: #1e40af;
            transform: translateX(4px);
        }

        .sidebar-nav ul li.active a {
            background: #1e40af;
            color: white;
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }

        .sidebar-nav ul li.active a i {
            color: white;
        }

        /* Active Indicator */
        .sidebar-nav ul li a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 0;
            background: #1e40af;
            border-radius: 0 4px 4px 0;
            transition: height 0.3s ease;
        }

        .sidebar-nav ul li.active a::before {
            height: 60%;
        }

        /* TOPBAR */
        .topbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 65px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            z-index: 999;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        .topbar .search-box {
            flex: 0 0 400px;
            position: relative;
        }

        .topbar .search-box input {
            width: 100%;
            padding: 10px 16px 10px 42px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .topbar .search-box input:focus {
            background: white;
            border-color: #1e40af;
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }

        .topbar .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
        }

        .topbar .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar .user-display {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #e0f2fe;
            border-radius: 12px;
            padding: 8px 16px;
            border: 1px solid #bae6fd;
        }

        .topbar .user-display i {
            color: #1e40af;
            font-size: 16px;
        }

        .topbar .user-display span {
            color: #1e293b;
            font-size: 13px;
            font-weight: 600;
        }

        .topbar .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .topbar .btn-home {
            background: #1e40af;
            box-shadow: 0 2px 6px rgba(30, 64, 175, 0.3);
        }

        .topbar .btn-home:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(30, 64, 175, 0.4);
        }

        .topbar .btn-home i {
            color: white;
            font-size: 16px;
        }

        .topbar .btn-logout {
            background: #ef4444;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
        }

        .topbar .btn-logout:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
        }

        .topbar .btn-logout i {
            color: white;
            font-size: 14px;
        }

        /* Sidebar Hidden State */
        .sidebar.hidden {
            width: 100px;
        }

        .sidebar.hidden .logo-section {
            justify-content: center;
        }

        .sidebar.hidden .logo-section .logo-text {
            display: none;
        }

        .sidebar.hidden .logo-section .logo-content {
            justify-content: center;
        }

        .sidebar.hidden .toggle-btn {
            margin: 5px auto;
            display: flex;
        }

        .sidebar.hidden .user-info {
            padding: 12px 10px;
        }

        .sidebar.hidden .user-info .user-header {
            margin-bottom: 0;
        }

        .sidebar.hidden .user-info .user-avatar {
            width: 35px;
            height: 35px;
        }

        .sidebar.hidden .user-info .user-details,
        .sidebar.hidden .user-info .caret,
        .sidebar.hidden .collapse-menu {
            display: none;
        }

        .sidebar.hidden .user-info .user-header {
            justify-content: center;
            padding: 6px 0;
        }

        .sidebar.hidden .edc-switch-section {
            display: none;
        }

        .sidebar.hidden .sidebar-nav ul li a span {
            display: none;
        }

        .sidebar.hidden .sidebar-nav ul li a {
            justify-content: center;
            padding: 10px;
        }

        .sidebar.hidden .sidebar-nav ul li a i {
            font-size: 18px;
        }

        .sidebar.hidden .sidebar-nav ul li a::before {
            display: none;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        .main-content {
            margin-left: 260px;
            margin-top: 65px;
            padding: 0;
            min-height: calc(100vh - 65px);
            transition: all 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        .topbar.expanded {
            left: 70px;
        }

        /* Smooth transitions */
        .sidebar,
        .main-content,
        .topbar {
            transition: all 0.3s ease;
        }

        .sidebar .logo-section .logo-text,
        .sidebar .user-info .user-details,
        .sidebar .sidebar-nav ul li a span {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <!-- Logo Section -->
        <div class="logo-section">
            <div class="logo-content">
                <div class="logo-icon">
                    <img src="{{ asset('images/LOGO_LAII.png') }}" alt="LAI">
                </div>
            </div>
            <button class="toggle-btn" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- User Info Section -->
        <div class="user-info">
            <div class="user-header" data-bs-toggle="collapse" href="#collapseExample" aria-expanded="false">
                <div class="user-avatar">
                    <img src="{{ asset('images/user.png') }}" alt="User Avatar">
                </div>
                <div class="user-details">
                    <h6>{{ Auth::user()->name }}</h6>
                    <small>{{ Auth::user()->department }}</small>
                </div>
                <i class="fas fa-chevron-down caret"></i>
            </div>
            
            <div class="collapse collapse-menu" id="collapseExample">
                <a href="#profile" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                    <i class="fas fa-key"></i>
                    Change Password
                </a>
            </div>
        </div>

        <!-- EDC Department Switch (Only for EDC users) - DROPDOWN VERSION -->
<!-- Super Access Department Switch (EDC & Plant 1 Tangerang) -->
@php
    $superDepartments = ['edc', 'plant 1 (tangerang)'];
    $isSuperAccess = in_array(strtolower(trim(Auth::user()->department)), $superDepartments);
@endphp

@if($isSuperAccess)
<div class="edc-switch-section">
    <div class="edc-switch-header" data-bs-toggle="collapse" href="#edcDepartmentCollapse" aria-expanded="false">
        <div class="edc-info">
            <span class="edc-title">Super Access</span>
            <span class="edc-current" id="currentRole">
                {{ session('edc_role', Auth::user()->department . ' (All Access)') }}
            </span>
        </div>
        <i class="fas fa-chevron-down edc-caret"></i>
    </div>

    <div class="collapse" id="edcDepartmentCollapse">
        <div class="edc-department-list">
            <button class="edc-dept-btn" data-dept="Sales & Marketing" onclick="switchDepartment('Sales & Marketing')">
                <i class="fas fa-shopping-cart"></i>
                <span>Sales & Marketing</span>
            </button>
            <button class="edc-dept-btn" data-dept="PPIC & Logistic" onclick="switchDepartment('PPIC & Logistic')">
                <i class="fas fa-box"></i>
                <span>PPIC & Logistic</span>
            </button>
            <button class="edc-dept-btn" data-dept="Product Development & QA" onclick="switchDepartment('Product Development & QA')">
                <i class="fas fa-flask"></i>
                <span>Product Dev & QA</span>
            </button>
        </div>
    </div>
</div>
@endif
        <!-- Navigation Menu -->
        <div class="sidebar-nav">
            <ul>
                <!-- Dashboard - hanya untuk PPIC & Logistic dan Product Development & QA -->
                @php
    $dept = strtolower(trim(Auth::user()->department));

    // Anggap Plant 1 sama seperti EDC untuk hak akses
    $isEDC = in_array($dept, ['edc', 'plant 1 (tangerang)']);

    $currentDept = $isEDC && session()->has('edc_role') 
        ? session('edc_role') 
        : Auth::user()->department;
        // Setup Notification hanya untuk PPIC & PDQA (HIDE untuk Sales & Marketing)
    $canAccessNotificationSettings = in_array($currentDept, ['PPIC & Logistic', 'Product Development & QA']) 
    && Auth::user()->isManager();
@endphp

                
                @if($currentDept === 'PPIC & Logistic' || $currentDept === 'Product Development & QA')
                <li class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.index') }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                @endif

                <!-- List Ticket -->
                <li class="{{ request()->is('tickets') && !request()->is('tickets/create') ? 'active' : '' }}">
                    <a href="{{ route('tickets.index') }}">
                        <i class="fas fa-clipboard-list"></i>
                        <span>List Ticket</span>
                    </a>
                </li>

                <!-- Create Ticket - hanya untuk Sales & Marketing -->
                @if($currentDept === 'Sales & Marketing')
                <li class="{{ request()->is('tickets/create') ? 'active' : '' }}">
                    <a href="{{ route('tickets.create') }}">
                        <i class="fas fa-plus"></i>
                        <span>Create Ticket</span>
                    </a>
                </li>
                <li class="{{ request()->is('tickets/waiting-approval-asm') ? 'active' : '' }}">
                    <a href="{{ route('tickets.waiting-approval-asm') }}">
                        <i class="fas fa-clock"></i>
                            <span>Waiting Approval</span>
                                <span class="badge bg-warning">
                                {{ \App\Models\Ticket::where('status', 'Waiting Approval ASM')->count() }}
                            </span>
                    </a>
                </li>
                @endif

                <!-- NCR - untuk PPIC & Logistic dan Product Development & QA -->
                @if($currentDept === 'PPIC & Logistic' || $currentDept === 'Product Development & QA')
                <li class="{{ request()->routeIs('ncr.history') || request()->is('ncr/*') ? 'active' : '' }}">
                    <a href="{{ route('ncr.history') }}">
                        <i class="fas fa-history"></i>
                        <span>NCR-Non NCR List</span>
                    </a>
                </li>
                @endif

                <!-- Setup Notification - MANAGER ONLY & NOT FOR SALES -->
                @if($canAccessNotificationSettings)
                <li class="{{ request()->routeIs('notifications.settings') ? 'active' : '' }}">
                    <a href="{{ route('notifications.settings') }}">
                        <i class="fas fa-bell"></i>
                        <span>Setup Notification</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>

    <!-- TOPBAR -->
    <div class="topbar" id="topbar">
        <div class="search-box">
            <i class="fa fa-search"></i>
            <input type="text" placeholder="Search...">
        </div>
        <div class="topbar-right">
            <div class="user-display">
                <i class="fa fa-user"></i>
                <span>{{ Auth::user()->name }}</span>
                <span style="color: #64748b;">({{ Auth::user()->id_card }})</span>
            </div>
            <button class="btn-action btn-home" onclick="window.location.href='{{ url('https://hub.lautanairindonesia.com/homeapps') }}'">
                <i class="fa fa-home"></i>
            </button>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <button class="btn-action btn-logout" id="logout-button">
                <i class="fa fa-power-off"></i>
            </button>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content" id="mainContent">
        @yield('content')
    </div>

    <!-- Modal Change Password -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="/change-password" id="changePasswordForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changePasswordLabel">Change Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" id="currentPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" name="new_password" id="newPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="new_password_confirmation" id="confirmNewPassword" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="confirmChangePassword">Change Password</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const topbar = document.getElementById('topbar');
            const mainContent = document.getElementById('mainContent');
            const toggleBtn = document.getElementById('sidebarToggle');
            const icon = toggleBtn.querySelector('i');
            const logoIcon = sidebar.querySelector('.logo-icon');

            sidebar.classList.toggle('hidden');
            topbar.classList.toggle('expanded');
            mainContent.classList.toggle('expanded');

            if (sidebar.classList.contains('hidden')) {
                logoIcon.style.display = 'none';
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-ellipsis-v');
            } else {
                logoIcon.style.display = 'flex';
                icon.classList.remove('fa-ellipsis-v');
                icon.classList.add('fa-bars');
            }
        }

        document.getElementById('sidebarToggle').addEventListener('click', toggleSidebar);

        // EDC Department Switch Functions
        function switchDepartment(department) {
            // Show loading
            Swal.fire({
                title: 'Switching Department...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // AJAX request to switch department
            fetch('{{ route("user.switch-department") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ department: department })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Reload page to update menu
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.error || 'Failed to switch department',
                        confirmButtonColor: '#1e40af'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while switching department',
                    confirmButtonColor: '#1e40af'
                });
            });
        }

        function resetDepartment() {
            Swal.fire({
                title: 'Reset to EDC?',
                text: "You will return to full EDC access",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Reset',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Resetting...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // AJAX request to reset department
                    fetch('{{ route("user.reset-department") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // Reload page to update menu
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.error || 'Failed to reset department',
                                confirmButtonColor: '#1e40af'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while resetting',
                            confirmButtonColor: '#1e40af'
                        });
                    });
                }
            });
        }

        // Highlight active department button on page load
        document.addEventListener('DOMContentLoaded', function() {
            const currentRole = document.getElementById('currentRole');
            if (currentRole) {
                const roleText = currentRole.textContent.trim();
                const buttons = document.querySelectorAll('.edc-dept-btn');
                
                buttons.forEach(btn => {
                    const dept = btn.getAttribute('data-dept');
                    if (roleText.includes(dept)) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });
            }
        });

        // Logout confirmation
        document.getElementById('logout-button').addEventListener('click', function(event) {
            event.preventDefault();
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out from the application.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1e40af',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        });

        // Change password confirmation
        document.getElementById('confirmChangePassword').addEventListener('click', function(e) {
            e.preventDefault();

            const currentPassword = document.getElementById('currentPassword').value.trim();
            const newPassword = document.getElementById('newPassword').value.trim();
            const confirmNewPassword = document.getElementById('confirmNewPassword').value.trim();

            if (!currentPassword || !newPassword || !confirmNewPassword) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Form',
                    text: 'Please fill out all fields before submitting.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            if (newPassword !== confirmNewPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch',
                    text: 'New password and confirmation do not match.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to change your password?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1e40af',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('changePasswordForm').submit();
                }
            });
        });
    </script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
        });
    </script>
    @endif

    @stack('scripts')
</body>
</html>