@extends('layouts.app')

@section('title', 'Layanan - Solusi Net Nusantara')

@section('content')
<!-- Header Section -->
<section class="relative pt-32 pb-12 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1920&h=600&fit=crop" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/80 via-red-800/60 to-transparent"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-5xl font-bold mb-4">Paket Layanan Internet</h1>
            <p class="text-xl text-white/90">Pilih paket yang sesuai dengan kebutuhan Anda</p>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            @if($products->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($products as $index => $product)
                        @php
                            $features = is_string($product->features) ? json_decode($product->features, true) : $product->features;
                            $isPopular = $product->badge === 'POPULER' || $product->badge === 'popular';
                        @endphp

                        @if($isPopular)
                            <!-- Popular Package (Different Style) -->
                            <div class="bg-gradient-to-br from-red-600 to-red-700 text-white p-8 relative">
                                <div class="absolute top-4 right-4 bg-yellow-400 text-gray-900 px-3 py-1 text-xs font-bold">
                                    {{ strtoupper($product->badge) }}
                                </div>
                                <div class="text-center mb-6">
                                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="{{ $product->icon }} text-4xl text-white"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold mb-2">{{ $product->name }}</h3>
                                    <div class="text-4xl font-bold mb-2">{{ $product->price }}</div>
                                    <p class="text-white/80">/bulan</p>
                                </div>
                                @if($features)
                                    <ul class="space-y-3 mb-8">
                                        @foreach($features as $feature)
                                            <li class="flex items-center">
                                                <i class='bx bx-check text-xl text-white mr-3'></i>
                                                {{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                                @auth
                                    <a href="{{ route('subscription.create', $product->id) }}" class="block w-full text-center px-6 py-3 bg-white text-red-600 font-semibold hover:bg-gray-100 transition-colors">
                                        Pilih Paket
                                    </a>
                                @else
                                    <a href="{{ route('login') }}?redirect={{ urlencode(route('subscription.create', $product->id)) }}" class="block w-full text-center px-6 py-3 bg-white text-red-600 font-semibold hover:bg-gray-100 transition-colors">
                                        Login untuk Berlangganan
                                    </a>
                                @endauth
                            </div>
                        @else
                            <!-- Regular Package -->
                            <div class="bg-white border-2 border-gray-200 p-8 hover:border-red-600 transition-all">
                                @if($product->badge)
                                    <div class="absolute top-4 right-4 bg-red-100 text-red-600 px-3 py-1 text-xs font-bold">
                                        {{ strtoupper($product->badge) }}
                                    </div>
                                @endif
                                <div class="text-center mb-6">
                                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="{{ $product->icon }} text-4xl text-red-600"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                                    <div class="text-4xl font-bold text-red-600 mb-2">{{ $product->price }}</div>
                                    <p class="text-gray-500">/bulan</p>
                                </div>
                                @if($features)
                                    <ul class="space-y-3 mb-8">
                                        @foreach($features as $feature)
                                            <li class="flex items-center text-gray-600">
                                                <i class='bx bx-check text-xl text-red-600 mr-3'></i>
                                                {{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                                @auth
                                    <a href="{{ route('subscription.create', $product->id) }}" class="block w-full text-center px-6 py-3 bg-red-600 text-white font-semibold hover:bg-red-700 transition-colors">
                                        Pilih Paket
                                    </a>
                                @else
                                    <a href="{{ route('login') }}?redirect={{ urlencode(route('subscription.create', $product->id)) }}" class="block w-full text-center px-6 py-3 bg-red-600 text-white font-semibold hover:bg-red-700 transition-colors">
                                        Login untuk Berlangganan
                                    </a>
                                @endauth
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class='bx bx-package text-5xl text-gray-400'></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Paket Belum Tersedia</h3>
                    <p class="text-gray-600">Silakan hubungi kami untuk informasi lebih lanjut.</p>
                    <a href="{{ route('contact') }}" class="inline-block mt-6 px-6 py-3 bg-red-600 text-white font-semibold hover:bg-red-700 transition-colors">
                        Hubungi Kami
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
