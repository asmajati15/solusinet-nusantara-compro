<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') | {{ strtoupper(config('app.name')) }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="The best internet provider and IT solution partner in Indonesia" name="description" />
    <meta content="Solusi Net Nusantara" name="author" />
    <meta name="referrer" content="origin-when-cross-origin" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- preloader css -->
    <link rel="stylesheet" href="{{ asset('/assets-admin') }}/css/preloader.min.css" type="text/css" />
    <!-- Bootstrap Css -->
    <link href="{{ asset('/assets-admin') }}/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet"
        type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('/assets-admin') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('/assets-admin') }}/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <!-- Stack Css -->
    @stack('stylesheets')
</head>

<body>
    <!-- <body data-layout="horizontal"> -->
    <div class="auth-page">
        <div class="container-fluid p-0">
            <div class="row g-0">
                <div class="col-xxl-3 col-lg-4 col-md-5">
                    <div class="auth-full-page-content d-flex p-sm-5 p-4">
                      @yield('content')
                    </div>
                    <!-- end auth full page content -->
                </div>
                <!-- end col -->
                <div class="col-xxl-9 col-lg-8 col-md-7">
                    <div class="auth-bg pt-md-5 p-4 d-flex">
                        <div class="bg-overlay bg-danger"></div>
                        <ul class="bg-bubbles">
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                        </ul>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container fluid -->
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('/assets-admin') }}/libs/jquery/jquery.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/metismenu/metisMenu.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/simplebar/simplebar.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/node-waves/waves.min.js"></script>
    <script src="{{ asset('/assets-admin') }}/libs/feather-icons/feather.min.js"></script>
    {{-- <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
    <script src="{{ asset('/assets-admin') }}/libs/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <!-- pace js -->
    <script src="{{ asset('/assets-admin') }}/libs/pace-js/pace.min.js"></script>
    <!-- password addon init -->
    <script src="{{ asset('/assets-admin') }}/js/pages/pass-addon.init.js"></script>
    <!-- Stack JS -->
    @stack('scripts')
</body>

</html>