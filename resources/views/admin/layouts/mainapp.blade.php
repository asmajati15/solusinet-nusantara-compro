<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>
        @yield('title') &dash; {{ config('app.name') }}
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="BSH - Bogor Smart Health, Satu Data Kesehatan Kota Bogor" name="description" />
    <meta content="Dinas Kesehatan Kota Bogor" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="referrer" content="origin-when-cross-origin" />

    <meta content="Themesbrand" name="author" />
    <!-- preloader css -->
    <link rel="stylesheet" href="{{ asset('/assets-admin') }}/css/preloader.min.css" type="text/css" />
    <!-- Bootstrap Css -->
    <link href="{{ asset('/assets-admin') }}/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Choices.js -->
    <link href="{{ asset('/assets-admin') }}/libs/choices.js/public/assets/styles/choices.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('/assets-admin') }}/css/icons.min.css" rel="stylesheet" type="text/css" />

    @stack('stylesheets')

    <!-- App Css-->
    <link rel="stylesheet" href="https://unpkg.com/placeholder-loading/dist/css/placeholder-loading.min.css">
    <link href="{{ asset('/assets-admin') }}/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets-admin') }}/css/custom.css" id="app-style" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets-admin') }}/libs/dropify/dist/css/dropify.min.css"rel="stylesheet" type="text/css" >

    <script>
        window.baseURL = `{{ url('/') }}`;
        window.pemberdayaanURL = `{{ config('app.pemberdayaan_url') }}`;
        window.csrfToken = `{{ csrf_token() }}`;
    </script>
</head>

<body>
    <!-- <body data-layout="horizontal"> -->
    <!-- Begin page -->
    <div id="layout-wrapper">


        <header id="page-topbar">
            <div class="navbar-header border-bottom border-5 border-danger">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="{{ asset('/assets') }}/img/solusinet-nusantara-icon.png" alt=""
                                    height="24">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('/assets') }}/img/solusinet-nusantara.png" alt=""
                                    height="36"> <span class="logo-txt text-danger"></span>
                            </span>
                        </a>

                        <a href="" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="{{ asset('/assets') }}/img/solusinet-nusantara-icon.png" alt=""
                                    height="24">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('/assets') }}/img/solusinet-nusantara.png" alt=""
                                    height="36"> <span class="logo-txt"></span>
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 font-size-16 header-item" id="vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>


                </div>


                <div class="d-flex">
                    <div class="dropdown d-none d-sm-inline-block">
                        <button type="button" class="btn header-item" id="mode-setting-btn">
                            <i data-feather="moon" class="icon-lg layout-mode-dark"></i>
                            <i data-feather="sun" class="icon-lg layout-mode-light"></i>
                        </button>
                    </div>

                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item bg-soft-light border-start border-end"
                            id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <img class="rounded-circle header-profile-user"
                                src="{{ URL::asset('assets/img/avatar.webp') }}" alt="Header Avatar">
                            <span class="d-none d-xl-inline-block ms-1 fw-medium">
                                {{ Auth::guard('admin')->user()->name }}
                            </span>
                            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a class="dropdown-item" href="{{ route('admin.auth.logout') }}"><i class="mdi mdi-logout font-size-16 align-middle me-1"></i> Keluar</a>
                        </div>
                    </div>

                </div>
            </div>
        </header>
        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">
            <div data-simplebar class="h-100">
                @include('admin.partials.sidebar')
            </div>
        </div>
        <!-- Left Sidebar End -->
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12">
                            <script>
                                document.write(new Date().getFullYear())
                            </script>
                            © {{ config('app.name') }}.
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->
    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    @stack('modal')
    <!-- JAVASCRIPT -->
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                // User tried to navigate back; force a redirect to the login page.
                window.location.reload();
            }
        });
    </script>
    <script src="{{ asset('/assets-admin') }}/libs/jquery/jquery.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/dom-purify/dist/purify.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/metismenu/metisMenu.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/simplebar/simplebar.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/node-waves/waves.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <!-- apexcharts js -->
    <script src="{{ asset('/assets-admin') }}/libs/apexcharts/apexcharts.min.js"></script>
    <!-- pace js -->
    <script src="{{ asset('/assets-admin') }}/libs/pace-js/pace.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/axios-1.7.7/dist/axios.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('/assets-admin') }}/js/app.js"></script>
    <script src="{{ asset('/assets-admin') }}/js/custom.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/dropify/dist/js/dropify.min.js"></script>

    @stack('scripts')

</body>

</html>
