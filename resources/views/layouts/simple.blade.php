<!doctype html>
<html lang="{{ config('app.locale') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

    <title>Bensinku - @yield('title')</title>

    <meta name="description" content="Bensinku CMS - Modern Fuel Management System">
    <meta name="author" content="Bensinku Team">
    <meta name="robots" content="noindex, nofollow">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Icons -->
    <link rel="shortcut icon" href="{{ asset('media/favicons/favicon-im.png') }}">
    <link rel="icon" sizes="192x192" type="image/png" href="{{ asset('media/favicons/favicon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('media/favicons/apple-touch-icon-180x180.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles -->
    @yield('css_before')
    <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/bootstrap.min.css') }}">
    
    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="{{ asset('/css/jquery-ui.css') }}">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('/js/plugins/select2/css/select2.min.css') }}">
    
    <!-- Bootstrap Datepicker CSS -->
    <link rel="stylesheet" href="{{ asset('/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    @yield('css_after')

    <!-- Scripts -->
    <script>
        window.Laravel = {!! json_encode(['csrfToken' => csrf_token()]) !!};
    </script>

    <style>
        /* Sidebar submenu styling */
        .submenu {
            transition: all 0.3s ease;
        }
        
        .submenu .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .submenu .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2) !important;
            border-radius: 4px;
        }
        
        .nav-link.active span {
            color: white !important;
        }
    </style>
</head>

<body>
    <div id="page-container" class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar bg-dark text-white" style="width: 280px; min-height: 100vh; transition: all 0.3s ease;">
            <div class="p-3">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <h4 class="text-gradient fw-bold mb-0">
                        <i class="fas fa-gas-pump me-2"></i>
                        BENSINKU
                    </h4>
                    <small class="text-muted">Fuel Management System</small>
                </div>

                <!-- Navigation -->
                <ul class="nav flex-column">
                    <!-- Dashboard -->
                    <li class="nav-item mb-2">
                        <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'home' ? 'active' : '' }}" href="/home">
                            <span class="fw-bold">Dashboard</span>
                        </a>
                    </li>

                    <!-- CRM Manager -->
                    <li class="nav-item mb-3">
                        <div class="nav-link text-white-50 d-flex align-items-center justify-content-between fw-bold" style="cursor: pointer;" onclick="toggleSubmenu('crm-manager')">
                            <span>CRM Manager</span>
                            <i class="fas fa-chevron-up" id="crm-manager-icon"></i>
                        </div>
                        <ul class="nav flex-column submenu" id="crm-manager-submenu" style="display: block;">
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'customer-database' ? 'active' : '' }}" href="/customer-database">
                                    <span class="fw-bold">Customer Database</span>
                                </a>
                            </li>
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'promo' ? 'active' : '' }}" href="/promo">
                                    <span>Promo</span>
                                </a>
                            </li>
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'product-settings' ? 'active' : '' }}" href="/product-settings">
                                    <span>Product Settings</span>
                                </a>
                            </li>
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'referral-info' ? 'active' : '' }}" href="/referral-info">
                                    <span>Referral Info</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Order Management -->
                    <li class="nav-item mb-3">
                        <div class="nav-link text-white-50 d-flex align-items-center justify-content-between fw-bold" style="cursor: pointer;" onclick="toggleSubmenu('order-management')">
                            <span>Order Management</span>
                            <i class="fas fa-chevron-up" id="order-management-icon"></i>
                        </div>
                        <ul class="nav flex-column submenu" id="order-management-submenu" style="display: block;">
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'order-manager' ? 'active' : '' }}" href="/order-manager">
                                    <span class="fw-bold">Order Manager</span>
                                </a>
                            </li>
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'order-review' ? 'active' : '' }}" href="/order-review">
                                    <span>Order Review</span>
                                </a>
                            </li>
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'order-reconciliation' ? 'active' : '' }}" href="/order-reconciliation">
                                    <span>Order Reconciliation</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- User Accessibility -->
                    <li class="nav-item mb-3">
                        <div class="nav-link text-white-50 d-flex align-items-center justify-content-between fw-bold" style="cursor: pointer;" onclick="toggleSubmenu('user-accessibility')">
                            <span>User Accessibility</span>
                            <i class="fas fa-chevron-up" id="user-accessibility-icon"></i>
                        </div>
                        <ul class="nav flex-column submenu" id="user-accessibility-submenu" style="display: block;">
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'cms-user-manager' ? 'active' : '' }}" href="/cms-user-manager">
                                    <span>CMS User Manager</span>
                                </a>
                            </li>
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'driver-manager' ? 'active' : '' }}" href="/driver-manager">
                                    <span>Driver Manager</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Utilities -->
                    <li class="nav-item mb-3">
                        <div class="nav-link text-white-50 d-flex align-items-center justify-content-between fw-bold" style="cursor: pointer;" onclick="toggleSubmenu('utilities')">
                            <span>Utilities</span>
                            <i class="fas fa-chevron-up" id="utilities-icon"></i>
                        </div>
                        <ul class="nav flex-column submenu" id="utilities-submenu" style="display: block;">
                            <li class="nav-item ms-3">
                                <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(2) == 'payment-method-setting' ? 'active' : '' }}" href="/utilities/payment-method-setting">
                                    <span>Payment Method Setting</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Reporting -->
                    <li class="nav-item mb-2">
                        <a class="nav-link text-white-50 d-flex align-items-center {{ Request::segment(1) == 'reporting' ? 'active' : '' }}" href="/reporting">
                            <span class="fw-bold">Reporting</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-grow-1">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <!-- Sidebar Toggle -->
                    <button class="btn btn-link sidebar-toggle d-lg-none">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Brand -->
                    <a class="navbar-brand d-none d-lg-block" href="/">
                        <i class="fas fa-gas-pump text-primary me-2"></i>
                        <span class="text-gradient fw-bold">BENSINKU</span>
                    </a>

                    <!-- Right Navigation -->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i>
                                <span>{{ Session::get('user')->email ?? 'User' }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('/js/app.js') }}"></script>
    <script src="{{ asset('/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- jQuery UI -->
    <script src="{{ asset('/js/plugins/jquery-ui/jquery-ui.js') }}"></script>
    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    
    <!-- Select2 -->
    <script src="{{ asset('/js/plugins/select2/js/select2.full.min.js') }}"></script>
    
    <!-- Bootstrap Datepicker -->
    <script src="{{ asset('/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Scripts -->
    <script>
        // Global success handler
        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: message,
                confirmButtonColor: '#198754',
                timer: 3000,
                timerProgressBar: true
            });
        }

        // Global error handler
        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: message,
                confirmButtonColor: '#dc3545'
            });
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Add active class to current nav item
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });

            // Initialize Bootstrap dropdowns manually if needed
            const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
            dropdownElementList.forEach(dropdownToggleEl => {
                new bootstrap.Dropdown(dropdownToggleEl);
            });

            // Initialize sidebar submenu functionality
            function toggleSubmenu(menuId) {
                const submenu = document.getElementById(menuId + '-submenu');
                const icon = document.getElementById(menuId + '-icon');
                
                if (submenu.style.display === 'none') {
                    submenu.style.display = 'block';
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                } else {
                    submenu.style.display = 'none';
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            }

            // Make toggleSubmenu function globally available
            window.toggleSubmenu = toggleSubmenu;

            // Initialize DataTables with modern styling
            if (typeof $ !== 'undefined') {
                $('.datatable').DataTable({
                    responsive: true,
                    language: {
                        search: "Search:",
                        lengthMenu: "Show _MENU_ entries per page",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Previous"
                        }
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                         '<"row"<"col-sm-12"tr>>' +
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    pageLength: 10,
                    order: [[0, 'desc']]
                });

                // Initialize Select2
                $('.select2').select2({
                    theme: 'bootstrap-5'
                });

                // AJAX setup
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // Global error handler for AJAX
                $(document).ajaxError(function(event, xhr, settings, error) {
                    showError('An error occurred while processing your request.');
                });
            }
        });
    </script>

    @yield('js_after')
</body>

</html>
