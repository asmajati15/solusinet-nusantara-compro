@extends('layouts.app')

@section('title', 'Kontak - Solusi Net Nusantara')

@section('content')
<!-- Header Section -->
<section class="relative pt-32 pb-12 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920&h=600&fit=crop" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/80 via-red-800/60 to-transparent"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-5xl font-bold mb-4">Hubungi Kami</h1>
            <p class="text-xl text-white/90">Kami siap membantu Anda 24/7</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        @if(session('success'))
                            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
                                <span class="font-medium">Sukses!</span> {{ session('success') }}
                            </div>
                        @endif

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name"
                                value="{{ old('name') }}"
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all @error('name') border-red-500 @enderror"
                                placeholder="Nama Anda"
                                required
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
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all @error('email') border-red-500 @enderror"
                                placeholder="email@example.com"
                                required
                            >
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                No. Telepon
                            </label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone"
                                value="{{ old('phone') }}"
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all @error('phone') border-red-500 @enderror"
                                placeholder="08123456789"
                            >
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                Subjek
                            </label>
                            <select 
                                id="subject" 
                                name="subject"
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all"
                            >
                                <option value="">Pilih Subjek</option>
                                <option value="info" {{ old('subject') == 'info' ? 'selected' : '' }}>Informasi Paket</option>
                                <option value="support" {{ old('subject') == 'support' ? 'selected' : '' }}>Support Teknis</option>
                                <option value="complaint" {{ old('subject') == 'complaint' ? 'selected' : '' }}>Keluhan</option>
                                <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                Pesan
                            </label>
                            <textarea 
                                id="message" 
                                name="message"
                                rows="5"
                                class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-red-600 focus:border-transparent transition-all @error('message') border-red-500 @enderror"
                                placeholder="Tulis pesan Anda di sini..."
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button 
                            type="submit" 
                            class="w-full bg-red-600 text-white py-3 font-semibold hover:bg-red-700 transition-colors"
                        >
                            Kirim Pesan
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>
                    <div class="space-y-6">
                        <!-- Address -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 flex items-center justify-center flex-shrink-0">
                                <i class='bx bx-location text-2xl text-red-600'></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">Alamat</h3>
                                <p class="text-gray-600">
                                    Jalan Kutai Utara No. 1, Kelurahan Sumber, Kecamatan Banjarsari, Kota Surakarta (Solo), Jawa Tengah, Indonesia.
                                </p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 flex items-center justify-center flex-shrink-0">
                                <i class='bx bx-phone text-2xl text-red-600'></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">Telepon</h3>
                                <a href="tel:+6281234567890" class="text-red-600 hover:text-red-700 font-medium">
                                    +62 812 3456 7890
                                </a>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 flex items-center justify-center flex-shrink-0">
                                <i class='bx bx-envelope text-2xl text-red-600'></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">Email</h3>
                                <a href="mailto:info@solusinetnusantara.com" class="text-red-600 hover:text-red-700 font-medium">
                                    info@solusinetnusantara.com
                                </a>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 flex items-center justify-center flex-shrink-0">
                                <i class='bx bx-clock text-2xl text-red-600'></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">Jam Operasional</h3>
                                <p class="text-gray-600">
                                    Senin - Jumat: 08:00 - 17:00<br>
                                    Sabtu: 08:30 - 13:00<br>
                                    Minggu: Tutup
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Lokasi Kami</h3>
                        <div class="w-full h-64 bg-gray-200 rounded-lg overflow-hidden">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4748.3932474579915!2d110.8048553!3d-7.544655099999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a141e60853ccf%3A0xaf72c493da6b8b36!2sJl.%20Kutai%20Utara%20No.1%2C%20Sumber%2C%20Kec.%20Banjarsari%2C%20Kota%20Surakarta%2C%20Jawa%20Tengah%2057138!5e1!3m2!1sid!2sid!4v1770392612312!5m2!1sid!2sid"
                                width="100%" 
                                height="100%" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-full">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

