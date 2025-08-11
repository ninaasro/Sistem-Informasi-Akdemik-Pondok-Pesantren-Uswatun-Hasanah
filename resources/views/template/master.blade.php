<!DOCTYPE html>
@php
    use Illuminate\Support\Facades\Auth;
@endphp

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Anisa - Aplikasi Nilai Santri</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ url('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ url('dist/css/adminlte.min.css') }}">

    <!-- Mobile Responsive CSS -->
    <style>
        /* Mobile Navigation Improvements */
        @media (max-width: 768px) {
            .main-header .navbar {
                padding: 0.5rem 1rem;
            }

            .navbar-nav .nav-link {
                padding: 0.5rem 0.75rem;
            }

            .brand-text {
                font-size: 1rem !important;
            }

            .brand-image {
                width: 30px !important;
                height: 30px !important;
            }

            /* Sidebar adjustments */
            .main-sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                z-index: 1050;
                transition: left 0.3s ease-in-out;
                width: 250px;
                height: 100vh;
            }

            .sidebar-open .main-sidebar {
                left: 0;
            }

            .main-sidebar .sidebar {
                padding-top: 4.5rem;
            }

            /* Content adjustments for mobile */
            .content-wrapper {
                margin-left: 0 !important;
                padding: 0 0.5rem;
            }

            .content-header {
                padding: 1rem 0.5rem;
            }

            .content-header h1 {
                font-size: 1.5rem;
            }

            /* Footer adjustments */
            .main-footer {
                margin-left: 0 !important;
                padding: 0.5rem;
                text-align: center;
            }

            .main-footer .float-right {
                float: none !important;
                display: block;
                margin-bottom: 0.5rem;
            }

            /* Profile button responsive */
            .profile-btn-mobile {
                padding: 4px 8px !important;
                font-size: 0.875rem;
            }

            .profile-btn-mobile .fas {
                margin-right: 0.25rem !important;
            }

            /* Dropdown menu adjustments */
            .dropdown-menu-right {
                right: 0 !important;
                left: auto !important;
                min-width: 280px;
            }

            /* Breadcrumb responsive */
            .breadcrumb {
                flex-wrap: wrap;
                font-size: 0.875rem;
            }

            /* User panel adjustments */
            .user-panel .info a {
                font-size: 0.9rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 150px;
                display: inline-block;
            }

            /* Navigation links spacing */
            .nav-sidebar .nav-link {
                padding: 0.75rem 1rem;
            }

            .nav-sidebar .nav-link p {
                font-size: 0.9rem;
            }

            /* Notification badge adjustments */
            .navbar-badge {
                font-size: 0.75rem;
                padding: 0.25em 0.4em;
            }
        }

        /* Tablet adjustments */
        @media (min-width: 768px) and (max-width: 991px) {
            .content-wrapper {
                padding: 0 1rem;
            }

            .brand-text {
                font-size: 1.1rem;
            }
        }

        /* Extra small devices adjustments */
        @media (max-width: 576px) {
            .navbar-nav .nav-item:not(:last-child) {
                margin-right: 0.25rem;
            }

            .dropdown-menu {
                min-width: 250px;
                max-width: calc(100vw - 2rem);
            }

            .content-header .row {
                margin: 0;
            }

            .content-header .col-sm-6 {
                padding: 0;
                margin-bottom: 0.5rem;
            }

            .breadcrumb {
                margin-bottom: 0;
                background: transparent;
                padding: 0;
            }

            /* Hide some elements on very small screens */
            .d-none-xs {
                display: none !important;
            }

            /* Make profile button smaller on xs screens */
            .profile-btn-xs {
                padding: 2px 6px !important;
                font-size: 0.75rem !important;
            }
        }

        /* Sidebar overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        @media (max-width: 768px) {
            .sidebar-open .sidebar-overlay {
                display: block;
            }
        }

        /* Improve touch targets */
        @media (max-width: 768px) {
            .nav-link, .dropdown-item {
                min-height: 44px;
                display: flex;
                align-items: center;
            }
        }

        /* Better table responsiveness */
        @media (max-width: 768px) {
            .table-responsive {
                border: none;
            }

            .card {
                margin-bottom: 1rem;
            }

            .card-header {
                padding: 0.75rem;
            }

            .card-body {
                padding: 0.75rem;
            }
        }
    </style>

    @yield('css')
</head>

<body class="hold-transition sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light" style="background-color: #f4f6f9; border-bottom: 1px solid #dee2e6;">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="../../index3.html" class="nav-link">Home</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge">15</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header">15 Notifications</span>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-envelope mr-2"></i> 4 new messages
                            <span class="float-right text-muted text-sm">3 mins</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-users mr-2"></i> 8 friend requests
                            <span class="float-right text-muted text-sm">12 hours</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                <a href="{{ route('profile.show') }}" class="nav-link d-flex align-items-center"
                style="background-color: #5a7334; color: white; border-radius: 6px; padding: 6px 10px; margin-top: 4px;">
                    <i class="fas fa-user mr-2"></i> <!-- Ikon user -->
                    Profile Saya
                </a>
            </li>

            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar elevation-4" style="background-color: #596035;">
            <!-- Brand Logo -->
            <a href="#" class="brand-link" style="background-color: #b5c75d; color: #333;">
                <img src="{{ asset('dist/img/logo.jpeg') }}" alt="Admin Logo"
                    class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-bold">Uswatun Hasanah</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        @if(Auth::check() && Auth::user()->hasFoto())
                                <img src="{{ Storage::url(Auth::user()->foto) }}"
                                 alt="Profile {{ Auth::user()->username }}"
                                 class="img-circle elevation-2"
                                 style="width: 34px; height: 34px; object-fit: cover;">
                        @else
                            <img src="{{ asset('dist/img/user2-160x160.jpg') }}"
                                 class="img-circle elevation-2"
                                 alt="User Image"
                                 style="width: 34px; height: 34px; object-fit: cover;">
                        @endif
                    </div>
                    <div class="info" style="font-weight: bold; font-style: italic;">
                        @if(Auth::check())
                            <a href="{{ route('profile.show') }}" class="d-block text-light">{{ Auth::user()->username }}</a>
                        @else
                            <a href="#" class="d-block text-light">Guest</a>
                        @endif
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                        @php
                            $role = Auth::user()->role ?? 'guest';
                        @endphp

                        @if($role === 'admin')
                            <li class="nav-item"><a href="{{ route('admin.guru.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-user-tie"></i> <p>Data Guru</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.kelas.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-school"></i> <p>Data Kelas</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.wali_kelas.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-id-badge"></i> <p>Data Wali Kelas</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.mapel.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-book"></i> <p>Data Mata Pelajaran</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.jadpel.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-calendar-alt"></i> <p>Jadwal Pelajaran</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.santri.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-user-graduate"></i> <p>Data Santri</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.wali.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-user-friends"></i> <p>Data Wali Santri</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.user.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-users"></i> <p>Data User</p></a></li>


                        @elseif($role === 'guru')
                            <li class="nav-item"><a href="{{ route('nilai.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-clipboard-list"></i> <p>Input Nilai Santri</p></a></li>
                            <li class="nav-item"><a href="{{ route('absen.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-user-check"></i> <p>Absensi Santri</p></a></li>

                        @elseif($role === 'wali_kelas')
                        <li class="nav-item"><a href="{{ route('wali_kelas.siswa') }}" class="nav-link text-light"><i class="nav-icon fas fa-users"></i> <p>Data Siswa Kelas</p></a></li>
                        <li class="nav-item"><a href="{{ route('nilai.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-clipboard-list"></i> <p>Input Nilai Santri</p></a></li>
                        <li class="nav-item"><a href="{{ route('absen.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-user-check"></i> <p>Absensi Santri</p></a></li>

                        @elseif($role === 'wali_santri')
                            <li class="nav-item"><a href="{{ route('nilai.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-book-reader"></i> <p>Lihat Nilai</p></a></li>
                            <li class="nav-item"><a href="{{ route('absen.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-user-clock"></i> <p>Absensi Santri</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.jadpel.index') }}" class="nav-link text-light"><i class="nav-icon fas fa-calendar-day"></i> <p>Jadwal Pelajaran</p></a></li>
                            <li class="nav-item">
                                <a href="{{ route('profile_anak') }}" class="nav-link text-light">
                                    <i class="nav-icon fas fa-child"></i> <p>Profil Anak</p>
                                </a>
                            </li>
                            @elseif($role === 'kepala_sekolah')
                                <li class="nav-item"><a href="{{ route('laporan.gabungan') }}" class="nav-link text-light"><i class="nav-icon fas fa-poll"></i> <p>Laporan Santri</p></a></li>
                            @endif

                        <li class="nav-item">
                            <a href="{{ route('actionlogout') }}" class="nav-link text-light">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>@yield('title')</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="href=../../index3.html">Home</a></li>
                                <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                @yield('content')
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <footer class="main-footer">
            <div class="float-right d-none d-sm-block">
                <b>Version</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2024 <a href="#" style="color: rgb(87, 108, 45);">Asro Fajriena</a>.</strong> All rights reserved.
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="{{ url('plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ url('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ url('dist/js/adminlte.min.js') }}"></script>

    <!-- Mobile Responsive JavaScript -->
    <script>
        // Mobile sidebar toggle
        function toggleMobileSidebar() {
            if (window.innerWidth <= 768) {
                document.body.classList.toggle('sidebar-open');
            }
        }

        function closeMobileSidebar() {
            document.body.classList.remove('sidebar-open');
        }

        // Close sidebar when clicking on content on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const contentWrapper = document.querySelector('.content-wrapper');
            if (contentWrapper) {
                contentWrapper.addEventListener('click', function() {
                    if (window.innerWidth <= 768 && document.body.classList.contains('sidebar-open')) {
                        closeMobileSidebar();
                    }
                });
            }

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    document.body.classList.remove('sidebar-open');
                }
            });

            // Prevent dropdown from closing when clicking inside
            const dropdownMenus = document.querySelectorAll('.dropdown-menu');
            dropdownMenus.forEach(function(dropdown) {
                dropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });

            // Improve touch scrolling on iOS
            if (/iPad|iPhone|iPod/.test(navigator.userAgent)) {
                document.body.style.webkitOverflowScrolling = 'touch';
                const sidebar = document.querySelector('.main-sidebar .sidebar');
                if (sidebar) {
                    sidebar.style.webkitOverflowScrolling = 'touch';
                }
            }
        });

        // Custom File Input
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        // Enhance dropdown behavior on mobile
        $(document).ready(function() {
            $('.dropdown-toggle').on('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    $(this).next('.dropdown-menu').toggle();
                }
            });

            // Close dropdowns when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu').hide();
                }
            });
        });
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: window.innerWidth <= 768,
            position: window.innerWidth <= 768 ? 'top-end' : 'center'
        });
    @elseif (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: window.innerWidth <= 768,
            position: window.innerWidth <= 768 ? 'top-end' : 'center'
        });
    @elseif (session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan',
            text: '{{ session('warning') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: window.innerWidth <= 768,
            position: window.innerWidth <= 768 ? 'top-end' : 'center'
        });
    @elseif (session('info'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: '{{ session('info') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: window.innerWidth <= 768,
            position: window.innerWidth <= 768 ? 'top-end' : 'center'
        });
    @endif
</script>
    @yield('js')
</body>
</html>
