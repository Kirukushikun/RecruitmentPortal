<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Applicant Dashboard</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
        <style>
            body {
                background: linear-gradient(135deg, #0172CE 0%, #3E8CDE 100%);
                min-height: 100vh;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            /* Sidebar Styles */
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: 280px;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-right: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
                z-index: 1000;
                transition: transform 0.3s ease;
            }

            .sidebar-header {
                padding: 20px;
                text-align: center;
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                color: white;
            }

            .sidebar-header img {
                max-width: 200px;
                height: auto;
                margin-bottom: 10px;
            }

            .sidebar-nav {
                padding: 20px 0;
            }

            .nav-item {
                margin-bottom: 5px;
            }

            .nav-link {
                display: flex;
                align-items: center;
                padding: 15px 25px;
                color: #333;
                text-decoration: none;
                transition: all 0.3s ease;
                border-radius: 0;
                font-weight: 500;
            }

            .nav-link:hover {
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                color: white;
                transform: translateX(5px);
            }

            .nav-link.active {
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                color: white;
                border-right: 4px solid #fff;
            }

            .nav-link i {
                margin-right: 12px;
                width: 20px;
                text-align: center;
            }

            /* Main Content Styles */
            .main-content {
                margin-left: 280px;
                padding: 30px;
                min-height: 100vh;
            }

            .content-header {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 15px;
                padding: 25px;
                margin-bottom: 30px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .stats-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 15px;
                padding: 25px;
                margin-bottom: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                transition: transform 0.3s ease;
            }

            .stats-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            }

            .stats-icon {
                width: 60px;
                height: 60px;
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                color: white;
                margin-bottom: 15px;
            }

            .stats-number {
                font-size: 2.5rem;
                font-weight: 700;
                color: #0172CE;
                margin-bottom: 5px;
            }

            .stats-label {
                color: #666;
                font-weight: 500;
                margin-bottom: 0;
            }

            .content-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 15px;
                padding: 25px;
                margin-bottom: 30px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .card-title {
                color: #0172CE;
                font-weight: 700;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .btn-primary {
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                border: none;
                border-radius: 50px;
                padding: 12px 30px;
                font-weight: 600;
                transition: transform 0.3s ease;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            }

            .table {
                background: white;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }

            .table thead th {
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                color: white;
                border: none;
                font-weight: 600;
                padding: 15px;
            }

            .table tbody td {
                padding: 15px;
                vertical-align: middle;
                border-color: #f0f0f0;
            }

            .badge {
                padding: 8px 12px;
                border-radius: 20px;
                font-weight: 500;
            }

            .badge-pending {
                background: #fff3cd;
                color: #856404;
            }

            .badge-approved {
                background: #d1edff;
                color: #0c5460;
            }

            .badge-rejected {
                background: #f8d7da;
                color: #721c24;
            }

            /* Mobile Responsive */
            @media (max-width: 768px) {
                .sidebar {
                    transform: translateX(-100%);
                }

                .sidebar.show {
                    transform: translateX(0);
                }

                .main-content {
                    margin-left: 0;
                    padding: 20px 15px;
                }

                .mobile-toggle {
                    display: block !important;
                }
            }

            .mobile-toggle {
                display: none;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: rgba(255, 255, 255, 0.9);
                border: none;
                border-radius: 10px;
                padding: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .profile-section {
                padding: 20px;
                border-top: 1px solid rgba(0, 0, 0, 0.1);
                margin-top: 20px;
            }

            .profile-info {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .profile-avatar {
                width: 50px;
                height: 50px;
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
                font-size: 18px;
            }

            .welcome-text {
                background: linear-gradient(45deg, #0172CE, #3E8CDE);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                font-weight: 700;
            }

            .skeleton-cell {
                /* padding: 15px; */
            }

            .skeleton {
                height: 25px;
                background-color: #e0e0e0;
                border-radius: 4px;
                animation: pulse 1.5s infinite ease-in-out;
            }

            .w-25 { width: 25%; }
            .w-50 { width: 50%; }
            .w-75 { width: 75%; }
            .w-100 { width: 100%; }

            @keyframes pulse {
                0% { opacity: 1; }
                50% { opacity: 0.4; }
                100% { opacity: 1; }
            }
        </style>
        {{-- @stack('styles') --}}
        @livewireStyles
    </head>
    <body>
        <!-- Mobile Toggle Button -->
        @livewire('applicant-dashboard.applicant-dashboard')

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

        <script>
            // function showSection(sectionName) {
            //     // Hide all sections
            //     document.querySelectorAll('.content-section').forEach(section => {
            //         section.style.display = 'none';
            //     });

            //     // Show selected section
            //     document.getElementById(sectionName + '-section').style.display = 'block';

            //     // Update active nav link
            //     document.querySelectorAll('.nav-link').forEach(link => {
            //         link.classList.remove('active');
            //     });
            //     event.target.classList.add('active');

            //     // Close sidebar on mobile after selection
            //     if (window.innerWidth <= 768) {
            //         document.getElementById('sidebar').classList.remove('show');
            //     }
            // }

            function toggleSidebar() {
                document.getElementById('sidebar').classList.toggle('show');
            }

            function logout() {
                Swal.fire({
                    title: 'Logout Confirmation',
                    text: 'Are you sure you want to logout?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#0172CE',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, logout',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to login page or handle logout
                        Swal.fire({
                            title: 'Logged Out!',
                            text: 'You have been successfully logged out.',
                            icon: 'success',
                            confirmButtonColor: '#0172CE'
                        }).then(() => {
                            // window.location.href = '/login';
                            console.log('Redirect to login page');
                        });
                    }
                });
            }

            // Initialize tooltips and other interactive elements
            document.addEventListener('DOMContentLoaded', function() {
                // Add any initialization code here
                console.log('Dashboard loaded successfully');
            });

            // Handle window resize for mobile responsiveness
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    document.getElementById('sidebar').classList.remove('show');
                }
            });
        </script>


        @yield('scriptss')
        @livewireScripts
        @stack('scripts')
        {{-- @stack('scriptsis')
        @stack('scripts_item_history')
        @stack('alert_scripts') --}}
    </body>
</html>
