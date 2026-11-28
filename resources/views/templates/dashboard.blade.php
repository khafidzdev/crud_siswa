<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
   <link rel="stylesheet" href="{{ asset('template/assets/css/bootstrap.css') }}">
<link rel="stylesheet" href="{{ asset('template/assets/vendors/chartjs/Chart.min.css') }}">
<link rel="stylesheet" href="{{ asset('template/assets/vendors/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('template/assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
<link rel="stylesheet" href="{{ asset('template/assets/css/app.css') }}">
<link rel="shortcut icon" href="{{ asset('template/assets/images/favicon.svg') }}" type="image/x-icon">
</head>
<body>
    <div id="app">
        <div id="sidebar" class='active'>
            <div class="sidebar-wrapper active">
    <div class="sidebar-header">
        <img src="{{ asset('template/assets/images/smk-alirsyad.svg') }}" alt="" srcset="">
    </div>
    <div class="sidebar-menu">
        <ul class="menu">            
                <li class='sidebar-title'>Menu</li>
               <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class='sidebar-link'>
                    <i data-feather="home" width="20"></i> 
                    <span>Dashboard</span>
                </a>                   
            </li>

            <li class="sidebar-item {{ request()->routeIs('siswa', 'tambah', 'edit') ? 'active' : '' }}">
                <a href="{{ route('siswa') }}" class='sidebar-link'>
                    <i data-feather="users" width="20"></i> 
                    <span>Data Siswa</span>
                </a>                   
            </li>
        </ul>
    </div>
    <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
</div>
        </div>
        <div id="main">
            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#"><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ml-auto">
                        <li class="dropdown">
                            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <div class="avatar mr-1">
                                    <img src="template/assets/images/avatar/avatar-s-1.png" alt="" srcset="">
                                </div>
                                <div class="d-none d-md-block d-lg-inline-block">Admin</div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><i data-feather="user"></i> Account</a>
                                <a class="dropdown-item active" href="#"><i data-feather="mail"></i> Messages</a>
                                <a class="dropdown-item" href="#"><i data-feather="settings"></i> Settings</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#"><i data-feather="log-out"></i> Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            @yield('content')
                {{-- <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-left">
                        <p>2020 &copy; Voler</p>
                    </div>
                    <div class="float-right">
                        <p>Crafted with <span class='text-danger'><i data-feather="heart"></i></span> by <a href="http://ahmadsaugi.com">Ahmad Saugi</a></p>
                    </div>
                </div>
            </footer> --}}
        </div>
    </div>
 <script src="{{ asset('template/assets/js/feather-icons/feather.min.js') }}"></script>
<script src="{{ asset('template/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('template/assets/js/app.js') }}"></script>

<script src="{{ asset('template/assets/vendors/chartjs/Chart.min.js') }}"></script>
<script src="{{ asset('template/assets/vendors/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('template/assets/js/pages/dashboard.js') }}"></script>

<script src="{{ asset('template/assets/vendors/simple-datatables/simple-datatables.js') }}"></script>
<script src="{{ asset('template/assets/js/vendors.js') }}"></script>

<script src="{{ asset('template/assets/js/main.js') }}"></script>
    
</body>
</html>
