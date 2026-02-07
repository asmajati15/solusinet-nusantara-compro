<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-red-600">
    <nav class="container mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo dan Nama Perusahaan -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('assets/img/solusinet-nusantara.png') }}" alt="Logo" class="h-16 w-auto">
            </div>

            <!-- Menu Navigasi Desktop -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-red-600 transition-colors font-medium {{ request()->routeIs('home') ? 'text-red-600' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('services') }}" class="text-gray-700 hover:text-red-600 transition-colors font-medium {{ request()->routeIs('services') ? 'text-red-600' : '' }}">
                    Layanan
                </a>
                <a href="{{ route('gallery') }}" class="text-gray-700 hover:text-red-600 transition-colors font-medium {{ request()->routeIs('gallery') ? 'text-red-600' : '' }}">
                    Gallery
                </a>
                <a href="{{ route('news') }}" class="text-gray-700 hover:text-red-600 transition-colors font-medium {{ request()->routeIs('news') ? 'text-red-600' : '' }}">
                    Berita
                </a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-red-600 transition-colors font-medium {{ request()->routeIs('contact') ? 'text-red-600' : '' }}">
                    Kontak
                </a>
            </div>

            <!-- Menu Aksi -->
            <div class="flex items-center space-x-4">
                @auth
                    <div class="relative group">
                        <button class="flex items-center space-x-2 px-4 py-2 text-gray-700 hover:text-red-600 transition-colors font-medium">
                            <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden md:block">{{ Auth::user()->name }}</span>
                            <i class='bx bx-chevron-down text-xl'></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-2">
                                <div class="px-4 border-b border-gray-200">
                                    <a href="{{ route('customer.dashboard') }}" class="px-4 -py-2">
                                        <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                    </a>
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors flex items-center gap-2">
                                        <i class='bx bx-log-out text-lg'></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 hover:text-red-600 transition-colors font-medium">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 flex items-center gap-1 bg-red-600 text-white hover:bg-red-700 transition-colors font-medium">
                        <i class='bx bx-user-plus text-xl'></i>
                        Daftar
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="lg:hidden p-2 text-gray-700 hover:text-red-600">
                    <i class='bx bx-menu text-2xl'></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden pb-4 border-t border-gray-200 mt-2">
            <div class="flex flex-col space-y-2 pt-4">
                <a href="{{ route('home') }}" class="px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-lg transition-colors {{ request()->routeIs('home') ? 'text-red-600 bg-red-50' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('services') }}" class="px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-lg transition-colors {{ request()->routeIs('services') ? 'text-red-600 bg-red-50' : '' }}">
                    Layanan
                </a>
                <a href="{{ route('gallery') }}" class="px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-lg transition-colors {{ request()->routeIs('gallery') ? 'text-red-600 bg-red-50' : '' }}">
                    Gallery
                </a>
                <a href="{{ route('news') }}" class="px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-lg transition-colors {{ request()->routeIs('news') ? 'text-red-600 bg-red-50' : '' }}">
                    Berita
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2 text-gray-700 hover:text-red-600 hover:bg-gray-50 rounded-lg transition-colors {{ request()->routeIs('contact') ? 'text-red-600 bg-red-50' : '' }}">
                    Kontak
                </a>
            </div>
        </div>
    </nav>
</header>

<script>
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>

