@extends('layouts.app')

@section('title', 'Pengajuan Berhasil - Solusi Net Nusantara')

@section('content')
<!-- Success Section -->
<section class="relative pt-32 pb-20 overflow-hidden min-h-screen flex items-center">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gray-50"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-2xl mx-auto text-center">
            <div class="bg-white p-12 shadow-2xl">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class='bx bx-check-circle text-6xl text-green-600'></i>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Pengajuan Berhasil Dikirim!</h1>
                
                <p class="text-lg text-gray-600 mb-8">
                    Terima kasih telah mengajukan langganan internet di Solusi Net Nusantara. 
                    Tim kami akan segera menghubungi Anda untuk proses survey dan pemasangan.
                </p>

                <div class="bg-gray-50 p-6 mb-8 text-left">
                    <h3 class="font-bold text-gray-900 mb-4">Langkah Selanjutnya:</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <span class="w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">1</span>
                            <span class="text-gray-600">Tim kami akan menghubungi Anda dalam 1x24 jam</span>
                        </li>
                        <li class="flex items-start">
                            <span class="w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">2</span>
                            <span class="text-gray-600">Survey lokasi akan dilakukan oleh teknisi kami</span>
                        </li>
                        <li class="flex items-start">
                            <span class="w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">3</span>
                            <span class="text-gray-600">Pemasangan dilakukan setelah survey selesai</span>
                        </li>
                    </ul>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 bg-red-600 text-white font-semibold hover:bg-red-700 transition-colors">
                        <i class='bx bx-home text-xl mr-2'></i>
                        Kembali ke Beranda
                    </a>
                    <a href="{{ route('services') }}" class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold hover:bg-gray-100 transition-colors">
                        <i class='bx bx-package text-xl mr-2'></i>
                        Lihat Paket Lain
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
