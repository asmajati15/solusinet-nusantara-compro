@extends('layouts.app')

@section('title', 'Pengajuan Langganan - ' . $product->name)

@section('content')
<!-- Header Section -->
<section class="relative pt-32 pb-12 overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/90 via-red-800/80 to-red-600/70"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">Pengajuan Langganan</h1>
            <p class="text-xl text-white/90">{{ $product->name }} - {{ $product->price }}</p>
        </div>
    </div>
</section>

<!-- Form Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Package Info Card -->
            <div class="bg-white border-2 border-red-600 p-6 mb-8 shadow-lg">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="{{ $product->icon }} text-3xl text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h3>
                        <p class="text-3xl font-bold text-red-600">{{ $product->price }}</p>
                    </div>
                </div>
                @if($product->features)
                    <ul class="mt-4 grid grid-cols-2 gap-2">
                        @foreach(json_decode($product->features, true) ?? [] as $feature)
                            <li class="flex items-center text-gray-600">
                                <i class='bx bx-check text-xl text-red-600 mr-2'></i>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Subscription Form -->
            <form id="subscriptionForm" class="bg-white p-8 shadow-lg">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <h2 class="text-2xl font-bold text-gray-900 mb-6">Data Pelanggan</h2>

                <!-- Contact Information -->
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                        <input type="text" name="name" id="name" value="{{ $user->name ?? '' }}" required
                               class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                        <input type="tel" name="phone" id="phone" required placeholder="08xx-xxxx-xxxx"
                               class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" id="email" value="{{ $user->email ?? '' }}" required
                               class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-6">Alamat Pemasangan</h2>

                <!-- Address Information -->
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap *</label>
                        <textarea name="address" id="address" rows="3" required placeholder="Jl. Nama Jalan No. XX, RT/RW, Kelurahan"
                                  class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"></textarea>
                    </div>
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">Kota/Kabupaten *</label>
                        <input type="text" name="city" id="city" required
                               class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="district" class="block text-sm font-medium text-gray-700 mb-2">Kecamatan *</label>
                        <input type="text" name="district" id="district" required
                               class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">Kode Pos *</label>
                        <input type="text" name="postal_code" id="postal_code" required maxlength="10"
                               class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-6">Lokasi GPS</h2>

                <!-- GPS Location -->
                <div class="mb-8">
                    <p class="text-sm text-gray-600 mb-4">Klik tombol di bawah untuk mendapatkan lokasi Anda saat ini. Lokasi ini akan digunakan untuk survey pemasangan.</p>
                    
                    <button type="button" id="getLocationBtn" 
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-colors mb-4">
                        <i class='bx bx-current-location text-xl mr-2'></i>
                        Dapatkan Lokasi Saat Ini
                    </button>

                    <div id="locationStatus" class="hidden mb-4 p-4 bg-green-100 text-green-700 rounded"></div>
                    <div id="locationError" class="hidden mb-4 p-4 bg-red-100 text-red-700 rounded"></div>

                    <div class="grid md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">Latitude *</label>
                            <input type="text" name="latitude" id="latitude" required readonly
                                   class="w-full px-4 py-3 border border-gray-300 bg-gray-100 focus:outline-none">
                        </div>
                        <div>
                            <label for="longitude" class="block text-sm font-medium text-gray-700 mb-2">Longitude *</label>
                            <input type="text" name="longitude" id="longitude" required readonly
                                   class="w-full px-4 py-3 border border-gray-300 bg-gray-100 focus:outline-none">
                        </div>
                    </div>

                    <!-- Map Preview -->
                    <div id="mapContainer" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Preview Lokasi</label>
                        <iframe id="mapFrame" 
                                src="" 
                                width="100%" 
                                height="256" 
                                frameborder="0" 
                                style="border:0; border-radius: 8px;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

                <!-- Notes -->
                <div class="mb-8">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan</label>
                    <textarea name="notes" id="notes" rows="3" placeholder="Catatan tambahan untuk tim survey (opsional)"
                              class="w-full px-4 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"></textarea>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit" id="submitBtn"
                            class="inline-flex items-center px-8 py-4 bg-red-600 text-white font-bold text-lg hover:bg-red-700 transition-colors">
                        <i class='bx bx-send text-xl mr-2'></i>
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        const btn = this;
        const statusDiv = document.getElementById('locationStatus');
        const errorDiv = document.getElementById('locationError');
        
        // Reset states
        statusDiv.classList.add('hidden');
        errorDiv.classList.add('hidden');
        btn.disabled = true;
        btn.innerHTML = '<i class="bx bx-loader-alt bx-spin text-xl mr-2"></i> Mendapatkan Lokasi...';

        if (!navigator.geolocation) {
            errorDiv.textContent = 'Geolocation tidak didukung oleh browser Anda.';
            errorDiv.classList.remove('hidden');
            btn.disabled = false;
            btn.innerHTML = '<i class="bx bx-current-location text-xl mr-2"></i> Dapatkan Lokasi Saat Ini';
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                document.getElementById('latitude').value = lat.toFixed(8);
                document.getElementById('longitude').value = lng.toFixed(8);

                statusDiv.textContent = 'Lokasi berhasil didapatkan!';
                statusDiv.classList.remove('hidden');

                // Show map container and update iframe
                document.getElementById('mapContainer').classList.remove('hidden');
                document.getElementById('mapFrame').src = `https://maps.google.com/maps?q=${lat},${lng}&z=15&output=embed`;

                btn.disabled = false;
                btn.innerHTML = '<i class="bx bx-current-location text-xl mr-2"></i> Perbarui Lokasi';
            },
            function(error) {
                let errorMessage = 'Gagal mendapatkan lokasi.';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = 'Izin lokasi ditolak. Silakan aktifkan izin lokasi di browser Anda.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = 'Informasi lokasi tidak tersedia.';
                        break;
                    case error.TIMEOUT:
                        errorMessage = 'Waktu permintaan lokasi habis.';
                        break;
                }
                errorDiv.textContent = errorMessage;
                errorDiv.classList.remove('hidden');
                btn.disabled = false;
                btn.innerHTML = '<i class="bx bx-current-location text-xl mr-2"></i> Dapatkan Lokasi Saat Ini';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    });

    // Form submission
    document.getElementById('subscriptionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin text-xl mr-2"></i> Mengirim...';

        const formData = new FormData(this);

        fetch('{{ route('subscription.store') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (response.redirected) {
                window.location.href = response.url;
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data && data.errors) {
                let errorMessages = Object.values(data.errors).flat().join('\n');
                alert('Terjadi kesalahan:\n' + errorMessages);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bx bx-send text-xl mr-2"></i> Kirim Pengajuan';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bx bx-send text-xl mr-2"></i> Kirim Pengajuan';
        });
    });
</script>
@endpush
