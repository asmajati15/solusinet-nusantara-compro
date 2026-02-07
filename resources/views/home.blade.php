@extends('layouts.app')

@section('title', 'Beranda - Solusi Net Nusantara')

@section('content')
@if(session('success'))
<div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-fade-in">
    <i class='bx bx-check-circle text-xl'></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-fade-in">
    <i class='bx bx-error-circle text-xl'></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<!-- Hero Slider Section -->
<section class="relative h-screen pt-20 overflow-hidden">
    <div id="hero-slider" class="relative h-full">
        <!-- Slide 1 -->
        <div class="slide absolute inset-0 w-full h-full opacity-100 transition-opacity duration-1000">
            <div class="relative w-full h-full">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1920&h=1080&fit=crop" alt="Internet Technology" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 lg:p-16">
                    <div class="max-w-4xl">
                        <h2 class="text-4xl lg:text-6xl font-bold text-white mb-4 uppercase tracking-tight">
                            INTERNET CEPAT & TERPERCAYA
                        </h2>
                        <p class="text-xl lg:text-2xl text-white/90 mb-6">
                            Solusi internet terbaik untuk kebutuhan digital Anda
                        </p>
                        <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-black font-semibold hover:bg-gray-100 transition-colors">
                            DISCOVER
                            <i class='bx bx-chevron-right text-xl'></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000">
            <div class="relative w-full h-full">
                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1920&h=1080&fit=crop" alt="Network Infrastructure" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 lg:p-16">
                    <div class="max-w-4xl">
                        <h2 class="text-4xl lg:text-6xl font-bold text-white mb-4 uppercase tracking-tight">
                            TEKNOLOGI FIBER OPTIC TERDEPAN
                        </h2>
                        <p class="text-xl lg:text-2xl text-white/90 mb-6">
                            Kecepatan tinggi dengan stabilitas maksimal
                        </p>
                        <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-black font-semibold hover:bg-gray-100 transition-colors">
                            DISCOVER
                            <i class='bx bx-chevron-right text-xl'></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000">
            <div class="relative w-full h-full">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920&h=1080&fit=crop" alt="Support Team" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 lg:p-16">
                    <div class="max-w-4xl">
                        <h2 class="text-4xl lg:text-6xl font-bold text-white mb-4 uppercase tracking-tight">
                            LAYANAN 24/7 TANPA HENTI
                        </h2>
                        <p class="text-xl lg:text-2xl text-white/90 mb-6">
                            Tim profesional siap membantu kapan saja
                        </p>
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-black font-semibold hover:bg-gray-100 transition-colors">
                            DISCOVER
                            <i class='bx bx-chevron-right text-xl'></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination Dots -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex gap-2 z-10">
        <button class="pagination-dot w-2 h-2 bg-white opacity-100 transition-opacity" data-slide="0"></button>
        <button class="pagination-dot w-2 h-2 bg-white opacity-50 transition-opacity" data-slide="1"></button>
        <button class="pagination-dot w-2 h-2 bg-white opacity-50 transition-opacity" data-slide="2"></button>
    </div>
</section>

<!-- Profil Perusahaan Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Tentang Solusi Net Nusantara</h2>
                {{-- <div class="w-24 h-1 bg-red-600 mx-auto"></div> --}}
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-6">Perusahaan Terpercaya Sejak 2010</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Solusi Net Nusantara adalah penyedia layanan internet terdepan di Indonesia dengan komitmen untuk memberikan pengalaman internet terbaik bagi setiap pelanggan. Dengan teknologi fiber optic terbaru dan infrastruktur yang handal, kami menjamin koneksi yang cepat, stabil, dan aman.
                    </p>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Tim profesional kami siap membantu 24/7 untuk memastikan layanan Anda berjalan dengan sempurna. Kami telah melayani ribuan pelanggan di seluruh Indonesia dengan kepuasan yang tinggi.
                    </p>
                    <div class="grid grid-cols-3 gap-6 mt-8">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-600 mb-2">10K+</div>
                            <div class="text-gray-600">Pelanggan</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-600 mb-2">99%</div>
                            <div class="text-gray-600">Uptime</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-600 mb-2">24/7</div>
                            <div class="text-gray-600">Support</div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="aspect-video overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&h=600&fit=crop" alt="Data Center" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Mengapa Pilih Solusi Net Nusantara?</h2>
                {{-- <div class="w-24 h-1 bg-red-600 mx-auto"></div> --}}
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($services as $service)
                <div class="bg-white p-8 border border-gray-200">
                    <div class="w-16 h-16 flex items-center justify-center mb-6">
                        @if(strpos($service->icon, 'bx ') === 0 || strpos($service->icon, 'bx-') === 0)
                            <i class='{{ $service->icon }} text-3xl text-red-600'></i>
                        @else
                            <i class='bx bx-check-circle text-3xl text-red-600'></i>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $service->title }}</h3>
                    <p class="text-gray-600">{{ $service->description }}</p>
                </div>
                @empty
                <div class="col-span-3 text-center text-gray-500 py-8">
                    <p>Tidak ada layanan tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Paket Layanan Internet</h2>
                <p class="text-xl text-gray-600">Pilih paket yang sesuai dengan kebutuhan Anda</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $index => $product)
                <div class="bg-white border-2 border-gray-200 p-8 hover:border-red-600 transition-all {{ $index == 1 ? 'bg-gradient-to-br from-red-600 to-red-700 text-white relative' : '' }}">
                    @if($product->badge && $index == 1)
                    <div class="absolute top-4 right-4 bg-yellow-400 text-gray-900 px-3 py-1 text-xs font-bold">
                        {{ strtoupper($product->badge) }}
                    </div>
                    @endif
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 {{ $index == 1 ? 'bg-white/20' : 'bg-red-100' }} rounded-full flex items-center justify-center mx-auto mb-4">
                            @if(strpos($product->icon, 'bx ') === 0 || strpos($product->icon, 'bx-') === 0)
                                <i class='{{ $product->icon }} text-4xl {{ $index == 1 ? 'text-white' : 'text-red-600' }}'></i>
                            @else
                                <i class='bx bx-package text-4xl {{ $index == 1 ? 'text-white' : 'text-red-600' }}'></i>
                            @endif
                        </div>
                        <h3 class="text-2xl font-bold {{ $index == 1 ? 'text-white' : 'text-gray-900' }} mb-2">{{ $product->name }}</h3>
                        <div class="text-4xl font-bold {{ $index == 1 ? 'text-white' : 'text-red-600' }} mb-2">{{ $product->price }}</div>
                        <p class="{{ $index == 1 ? 'text-white/80' : 'text-gray-500' }}">/bulan</p>
                    </div>
                    <ul class="space-y-3 mb-8">
                        @if($product->features && is_array($product->features))
                            @foreach($product->features as $feature)
                            <li class="flex items-center {{ $index == 1 ? 'text-white' : 'text-gray-600' }}">
                                <i class='bx bx-check text-xl {{ $index == 1 ? 'text-white' : 'text-red-600' }} mr-3'></i>
                                {{ $feature }}
                            </li>
                            @endforeach
                        @endif
                    </ul>
                    <a href="{{ route('services') }}" class="block w-full text-center px-6 py-3 {{ $index == 1 ? 'bg-white text-red-600 hover:bg-gray-100' : 'bg-red-600 text-white hover:bg-red-700' }} font-semibold transition-colors">
                        Pilih Paket
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="py-20 bg-gray-900 relative overflow-hidden">
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-red-600/20 rounded-full blur-3xl"></div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-4xl lg:text-5xl font-bold text-white mb-4 uppercase tracking-tight">INFORMASI TERBARU</h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                @forelse($latestNews as $news)
                <a href="{{ route('news.detail', $news->id) }}" class="group relative bg-white/5 backdrop-blur-sm border border-white/10 hover:border-red-600 transition-all block">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/images/'.$news->image) }}" alt="{{ $news->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                        
                        <!-- Share Icon -->
                        <div class="absolute top-4 right-4 z-10">
                            <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white/30 transition-colors" onclick="event.preventDefault(); shareNews({{ $news->id }}, '{{ $news->title }}');">
                                <i class='bx bx-share-alt text-white text-xl'></i>
                            </button>
                        </div>
                        
                        <!-- Date and Category -->
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-red-500 font-bold text-sm uppercase">
                                    @php
                                        $date = \Carbon\Carbon::parse($news->date);
                                        echo $date->format('d M Y');
                                    @endphp
                                </span>
                                <span class="text-white font-semibold text-sm uppercase">{{ $news->category }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <div class="p-6">
                        <h3 class="text-white font-bold text-lg uppercase tracking-tight leading-tight line-clamp-2">
                            {{ $news->title }}
                        </h3>
                    </div>
                </a>
                @empty
                <div class="col-span-3 text-center text-white/60 py-12">
                    <p>Tidak ada berita tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
            
            <!-- View All Button -->
            <div class="flex justify-end">
                <a href="{{ route('news') }}" class="inline-flex items-center gap-2 text-white font-semibold hover:text-red-500 transition-colors group">
                    <span class="uppercase">LIHAT SEMUA</span>
                    <i class='bx bx-chevron-right-circle text-2xl group-hover:translate-x-1 transition-transform'></i>
                </a>
            </div>
        </div>
    </div>
</section>

@include('components.partners')

@endsection

@push('scripts')
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.pagination-dot');
    const totalSlides = slides.length;

    function showSlide(index) {
        // Hide all slides
        slides.forEach((slide, i) => {
            slide.style.opacity = i === index ? '1' : '0';
        });

        // Update dots
        dots.forEach((dot, i) => {
            dot.style.opacity = i === index ? '1' : '0.5';
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
    }

    // Auto play slider
    setInterval(nextSlide, 5000);

    // Dot navigation
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });

    // Initialize
    showSlide(0);

    // Auto hide flash messages
    setTimeout(function() {
        const flashMessages = document.querySelectorAll('.fixed.top-20');
        flashMessages.forEach(function(msg) {
            msg.style.opacity = '0';
            msg.style.transition = 'opacity 0.5s';
            setTimeout(function() {
                msg.remove();
            }, 500);
        });
    }, 5000);

    // Share News Function
    function shareNews(newsId, title) {
        const url = window.location.origin + '/berita/' + newsId;
        if (navigator.share) {
            navigator.share({
                title: title,
                url: url
            }).catch(console.error);
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(url).then(() => {
                alert('Link berita berhasil disalin!');
            });
        }
    }
</script>
@endpush

