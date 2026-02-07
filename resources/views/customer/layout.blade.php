<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Customer Area</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Top Navigation -->
    <nav class="bg-white border-b border-gray-200 fixed w-full z-30 top-0">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start">
                    <a href="{{ route('home') }}" class="text-xl font-bold flex items-center lg:ml-2.5">
                        <img src="{{ asset('assets/img/solusinet-nusantara.png') }}" alt="Solusi Net Nusantara" class="w-32">
                    </a>
                </div>
                <div class="flex items-center">
                    <div class="flex items-center ml-3">
                        <div class="text-sm mr-4 hidden md:block">
                            Logged in as <strong>{{ Auth::user()->name }}</strong>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-red-600">
                                <i class='bx bx-log-out text-2xl'></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside id="logo-sidebar" class="fixed top-0 left-0 z-20 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-3 pb-4 overflow-y-auto bg-white">
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="{{ route('customer.profile') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group {{ request()->routeIs('customer.profile') ? 'bg-gray-100' : '' }}">
                        <i class='bx bx-user text-xl text-gray-500 transition duration-75 group-hover:text-gray-900'></i>
                        <span class="ml-3">Profil Saya</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('customer.subscriptions.index') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group {{ request()->routeIs('customer.subscriptions.*') ? 'bg-gray-100' : '' }}">
                        <i class='bx bx-package text-xl text-gray-500 transition duration-75 group-hover:text-gray-900'></i>
                        <span class="flex-1 ml-3 whitespace-nowrap">Langganan Saya</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                        <i class='bx bx-home text-xl text-gray-500 transition duration-75 group-hover:text-gray-900'></i>
                        <span class="flex-1 ml-3 whitespace-nowrap">Kembali ke Beranda</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Content -->
    <div class="p-4 sm:ml-64 mt-14">
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
                <span class="font-medium">Sukses!</span> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
                <span class="font-medium">Error!</span> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>
