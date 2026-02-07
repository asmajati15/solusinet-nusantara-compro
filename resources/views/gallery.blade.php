@extends('layouts.app')

@section('title', 'Gallery - Solusi Net Nusantara')

@section('content')
<!-- Header Section -->
<section class="relative pt-32 pb-12 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1920&h=600&fit=crop" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/80 via-red-800/60 to-transparent"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-5xl font-bold mb-4">Gallery Perusahaan</h1>
            <p class="text-xl text-white/90">Lihat aktivitas dan infrastruktur kami</p>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Filter Buttons -->
            @php
                $categories = $galleries->pluck('category')->unique()->sort()->values();
            @endphp
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <button class="filter-btn px-6 py-2 bg-red-600 text-white font-medium hover:bg-red-700 transition-colors" data-category="all">
                    Semua
                </button>
                @foreach($categories as $category)
                <button class="filter-btn px-6 py-2 bg-gray-200 text-gray-700 font-medium hover:bg-gray-300 transition-colors" data-category="{{ $category }}">
                    {{ $category }}
                </button>
                @endforeach
            </div>

            <!-- Gallery Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="gallery-grid">
                @forelse($galleries as $gallery)
                <div class="gallery-item group relative overflow-hidden" data-category="{{ $gallery->category }}">
                    <div class="aspect-video">
                        <img src="{{ asset('storage/images/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <p class="text-white font-semibold text-lg">{{ $gallery->title }}</p>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center text-gray-500 py-12">
                    <p>Tidak ada galeri tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Gallery Filter
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Update button styles
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-red-600', 'text-white');
                b.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.remove('bg-gray-200', 'text-gray-700');
            this.classList.add('bg-red-600', 'text-white');
            
            // Filter gallery items
            document.querySelectorAll('.gallery-item').forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush

