@extends('customer.layout')

@section('title', 'Detail Langganan')

@section('content')
<div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Detail Langganan #{{ $subscription->id }}</h2>
        <a href="{{ route('customer.subscriptions.index') }}" class="text-blue-600 hover:underline flex items-center">
            <i class='bx bx-arrow-back mr-1'></i> Kembali
        </a>
    </div>

    <!-- Status Banner -->
    <div class="mb-8 p-4 rounded-lg 
        @if($subscription->status == 'pending') bg-yellow-50 text-yellow-800 border border-yellow-200
        @elseif($subscription->status == 'approved') bg-blue-50 text-blue-800 border border-blue-200
        @elseif($subscription->status == 'completed') bg-green-50 text-green-800 border border-green-200
        @elseif($subscription->status == 'rejected') bg-red-50 text-red-800 border border-red-200
        @endif">
        <div class="flex items-center">
            <i class='bx 
                @if($subscription->status == 'pending') bx-time
                @elseif($subscription->status == 'approved') bx-check-circle
                @elseif($subscription->status == 'completed') bx-check-double
                @elseif($subscription->status == 'rejected') bx-x-circle
                @endif text-2xl mr-3'></i>
            <div>
                <h3 class="font-bold text-lg capitalize">{{ $subscription->status }}</h3>
                <p class="text-sm">
                    @if($subscription->status == 'pending')
                        Pengajuan Anda sedang ditinjau oleh tim kami.
                    @elseif($subscription->status == 'approved')
                        Pengajuan disetujui. Tim teknisi akan segera menghubungi Anda untuk jadwal instalasi.
                    @elseif($subscription->status == 'completed')
                        Layanan aktif sejak {{ $subscription->active_at ? $subscription->active_at->format('d F Y') : '-' }}.
                    @elseif($subscription->status == 'rejected')
                        Pengajuan ditolak atau dibatalkan. Hubungi admin untuk informasi lebih lanjut.
                    @endif
                </p>
                @if($subscription->notes)
                    <div class="mt-2 text-sm italic border-t border-black/10 pt-2">
                        <strong>Catatan:</strong> {{ $subscription->notes }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        <!-- Package Details -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b">Informasi Paket</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <i class="{{ $subscription->product->icon ?? 'bx bx-package' }} text-2xl text-red-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">{{ $subscription->product->name ?? 'Paket Tidak Dikenal' }}</h4>
                        <p class="text-red-600 font-bold">{{ $subscription->product->price ?? '' }} / bulan</p>
                    </div>
                </div>
                @if($subscription->product && $subscription->product->features)
                    <ul class="space-y-2">
                        @foreach(json_decode($subscription->product->features, true) ?? [] as $feature)
                            <li class="flex items-center text-sm text-gray-600">
                                <i class='bx bx-check text-green-500 mr-2'></i> {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Installation Details -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b">Lokasi Pemasangan</h3>
            <ul class="space-y-3 text-sm text-gray-700">
                <li class="flex"><span class="w-32 font-medium text-gray-500">Nama Kontak:</span> {{ $subscription->name }}</li>
                <li class="flex"><span class="w-32 font-medium text-gray-500">Telepon:</span> {{ $subscription->phone }}</li>
                <li class="flex"><span class="w-32 font-medium text-gray-500">Alamat:</span> <span class="flex-1">{{ $subscription->address }}</span></li>
                <li class="flex"><span class="w-32 font-medium text-gray-500">Kota/Kec:</span> {{ $subscription->city }}, {{ $subscription->district }}</li>
                <li class="flex"><span class="w-32 font-medium text-gray-500">Kode Pos:</span> {{ $subscription->postal_code }}</li>
            </ul>

            <div class="mt-4">
                <iframe 
                    src="https://maps.google.com/maps?q={{ $subscription->latitude }},{{ $subscription->longitude }}&z=15&output=embed"
                    width="100%" 
                    height="200" 
                    frameborder="0" 
                    style="border:0; border-radius: 8px;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Cancellation Section -->
    @if($subscription->status == 'completed' && $subscription->active_at)
        @php
            $activeDate = \Carbon\Carbon::parse($subscription->active_at);
            $minCancellationDate = $activeDate->copy()->addMonth();
            $canCancel = now()->gte($minCancellationDate);
            $daysRemaining = now()->diffInDays($minCancellationDate);
        @endphp

        <div class="mt-10 border-t border-gray-200 pt-6">
            <h3 class="text-lg font-bold text-red-600 mb-2">Zona Bahaya</h3>
            <p class="text-sm text-gray-600 mb-4">Jika Anda ingin berhenti berlangganan, Anda dapat membatalkannya di sini provided syarat minimal berlangganan 1 bulan terpenuhi.</p>
            
            @if($canCancel)
                <button onclick="confirmCancellation()" class="px-5 py-2.5 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 focus:ring-4 focus:ring-red-300 transition">
                    Batalkan Langganan
                </button>
            @else
                <button disabled class="px-5 py-2.5 bg-gray-300 text-gray-500 font-medium rounded-lg cursor-not-allowed" title="Minimal berlangganan 1 bulan">
                    Batalkan Langganan (Tersedia dalam {{ $daysRemaining }} hari)
                </button>
                <p class="text-xs text-red-500 mt-2">* Pembatalan baru dapat dilakukan setelah 1 bulan berlangganan (mulai {{ $minCancellationDate->format('d M Y') }}).</p>
            @endif
        </div>

        <form id="cancelForm" action="{{ route('customer.subscriptions.cancel', $subscription->id) }}" method="POST" class="hidden">
            @csrf
        </form>

        <script>
            function confirmCancellation() {
                if(confirm('Apakah Anda yakin ingin membatalkan langganan ini? Tindakan ini tidak dapat dibatalkan.')) {
                    document.getElementById('cancelForm').submit();
                }
            }
        </script>
    @endif
</div>
@endsection
