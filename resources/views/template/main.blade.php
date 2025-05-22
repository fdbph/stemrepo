<?php use Illuminate\Support\Facades\Auth;

    $user = Auth::user(); ?>

    <!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Responsive HTML Admin Dashboard Template based on Bootstrap 5">
    <meta name="author" content="NobleUI">
    <meta name="keywords" content="nobleui, bootstrap, bootstrap 5, bootstrap5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

    <title>RGBS </title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- End fonts -->

    <!-- core:css -->
    <link rel="stylesheet" href="../../../noble-assets/vendors/core/core.css">
    <!-- endinject -->

    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->

    <!-- inject:css -->
    <link rel="stylesheet" href="../../../noble-assets/vendors/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="../../../noble-assets/fonts/feather-font/css/iconfont.css">
    <link rel="stylesheet" href="../../../noble-assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="../../../noble-assets/css/demo3/style.min.css">
    <!-- End layout styles -->

    <link rel="shortcut icon" href="../../../noble-assets/images/favicon.png"/>
    @stack('styles')

    <style>
        .table td img {
            width: 60px;
            height: 60px;
            border-radius: 100%;
        }

        .table td, .table th {
            white-space: nowrap;
            vertical-align: middle;
            text-align: center;
        }
    </style>
</head>
<body>
<?php $user = session()->get('user'); ?>
<div class="main-wrapper">

    <!-- partial:../../partials/_navbar.html -->
    <div class="horizontal-menu">
        @include('template.navbar')
        <nav class="bottom-navbar">
            <div class="container">
                <ul class="nav page-navigation">
                    @if($user->role !== "student")
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard">
                                <i class="link-icon" data-feather="box"></i>
                                <span class="menu-title">Dashboard</span>
                            </a>
                        </li>
                    @endif
                        @if(isAdmin($user->role))
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-inbox link-icon"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg>
                                    <span class="menu-title">Manage</span>
                                    <i class="link-arrow"></i>
                                </a>
                                <div class="submenu">
                                    <ul class="submenu-item">
                                        <li class="nav-item"><a class="nav-link" href="/student">Students</a></li>
                                        <li class="nav-item"><a class="nav-link" href="/course">Departments</a></li>
                                        <li class="nav-item"><a class="nav-link" href="/field-of-study">Field of Study</a></li>
                                        <li class="nav-item"><a class="nav-link" href="/academic-degree">Academic Program</a></li>
                                        <li class="nav-item"><a class="nav-link" href="/subject">Subjects</a></li>
                                        <li class="nav-item"><a class="nav-link" href="/faculty">Faculty</a></li>
                                        <li class="nav-item"><a class="nav-link" href="/users">Users</a></li>
                                </div>
                            </li>



                        @endif

                    <li class="nav-item">
                        <a class="nav-link" href="/archive">
                            <i class="link-icon" data-feather="book-open"></i>
                            <span class="menu-title">Document Archives</span>
                        </a>
                    </li>



                    <li class="nav-item">
                        <a class="nav-link" href="/capstone-trash">
                            <i class="link-icon" data-feather="trash"></i>
                            <span class="menu-title">Deleted Archives</span>
                        </a>
                    </li>

                    @if($user->role == "admin")
                        <li class="nav-item">
                            <a class="nav-link" href="/audit-trail">
                                <i class="link-icon" data-feather="book-open"></i>
                                <span class="menu-title">Audit Trail</span>
                            </a>
                        </li>
                    @endif



                    @if($user->role !== "student")
                        <li class="nav-item">
                            <a class="nav-link" href="/report">
                                <i class="link-icon" data-feather="printer"></i>
                                <span class="menu-title">Reports</span>
                            </a>
                        </li>
                    @endif

                        <li class="nav-item">
                            <a class="nav-link" href="/backup">
                                <i class="link-icon" data-feather="download"></i>
                                <span class="menu-title">Data Backup</span>
                            </a>
                        </li>


                </ul>
            </div>
        </nav>
    </div>
    <!-- partial -->

    <div class="page-wrapper">

        <div class="page-content">
            @yield('content')
        </div>

        <!-- partial:../../partials/_footer.html -->
        <footer class="footer border-top">
            <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between py-3 small">
                {{--                <p class="text-muted mb-1 mb-md-0">Copyright © 2022 <a href="https://www.nobleui.com" target="_blank">NobleUI</a>.</p>--}}

            </div>
        </footer>
        <!-- partial -->

    </div>
</div>

<!-- core:js -->
<script src="../../../noble-assets/vendors/core/core.js"></script>
<!-- endinject -->

<!-- Plugin js for this page -->
<!-- End plugin js for this page -->

<!-- inject:js -->
<script src="../../../noble-assets/vendors/feather-icons/feather.min.js"></script>
<script src="../../../noble-assets/js/template.js"></script>
<!-- endinject -->

<!-- Custom js for this page -->
<!-- End custom js for this page -->

@stack('scripts')

</body>
</html>
