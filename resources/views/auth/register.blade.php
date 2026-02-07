@extends('layouts.app')

@section('title', 'Daftar - Solusi Net Nusantara')

@section('content')
<!-- Header Section -->
<section class="relative pt-32 pb-12 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1920&h=600&fit=crop" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/80 via-red-800/60 to-transparent"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-5xl font-bold mb-4">Daftar</h1>
            <p class="text-xl text-white/90">Buat akun baru dan nikmati layanan terbaik</p>
        </div>
    </div>
</section>

<div class="pt-12 min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-md mx-auto">
            <div class="bg-white rounded-2xl border border-gray-200 p-8">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class='bx bx-user-plus text-3xl text-red-600'></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h2>
                    <p class="text-gray-600">Daftar sekarang dan nikmati layanan terbaik</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            required 
                            autofocus
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all @error('name') border-red-500 @enderror"
                            placeholder="John Doe"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            required
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all @error('email') border-red-500 @enderror"
                            placeholder="nama@email.com"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all @error('password') border-red-500 @enderror"
                            placeholder="••••••••"
                        >
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all"
                            placeholder="••••••••"
                        >
                    </div>

                    <div class="flex items-start">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms"
                            required
                            class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-600 mt-1"
                        >
                        <label for="terms" class="ml-2 text-sm text-gray-600">
                            Saya setuju dengan <a href="#" class="text-red-600 hover:text-red-700 font-medium">Syarat & Ketentuan</a> dan <a href="#" class="text-red-600 hover:text-red-700 font-medium">Kebijakan Privasi</a>
                        </label>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-red-600 text-white py-3 font-semibold hover:bg-red-700 transition-colors"
                    >
                        Daftar
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-red-600 hover:text-red-700 font-semibold">
                            Masuk sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

