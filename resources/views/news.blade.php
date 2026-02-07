@extends('layouts.app')

@section('title', 'Berita - Solusi Net Nusantara')

@section('content')
<!-- Header Section -->
<section class="relative pt-32 pb-12 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1920&h=600&fit=crop" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/80 via-red-800/60 to-transparent"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-5xl font-bold mb-4">News</h1>
            <p class="text-xl text-white/90">Berita dan informasi terbaru dari Solusi Net Nusantara</p>
        </div>
    </div>
</section>

<!-- News Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header with Search -->
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900">News</h2>
                <button class="w-12 h-12 flex items-center justify-center text-gray-600 hover:text-red-600 transition-colors">
                    <i class='bx bx-search text-3xl'></i>
                </button>
            </div>

            @if($allNews->count() > 0)
            <!-- Top Row - 2 Large Cards -->
            <div class="grid md:grid-cols-2 gap-8 mb-8">
                @foreach($allNews->take(2) as $news)
                <a href="{{ route('news.detail', $news->id) }}" class="group relative bg-white border border-gray-200 hover:border-red-600 transition-all overflow-hidden block">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/images/'.$news->image) }}" alt="{{ $news->title }}" class="w-full h-96 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
                        
                        <!-- Share Icon -->
                        <div class="absolute top-4 right-4 z-10">
                            <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white/30 transition-colors" onclick="event.preventDefault(); shareNews({{ $news->id }}, '{{ $news->title }}');">
                                <i class='bx bx-share-alt text-white text-xl'></i>
                            </button>
                        </div>
                        
                        <!-- Date and Category -->
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <div class="flex items-center justify-between mb-3">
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
                    <div class="p-6 bg-white">
                        <h3 class="text-gray-900 font-bold text-xl uppercase tracking-tight leading-tight">
                            {{ $news->title }}
                        </h3>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Bottom Row - 3 Small Cards -->
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($allNews->skip(2)->take(3) as $news)
                <a href="{{ route('news.detail', $news->id) }}" class="group relative bg-white border border-gray-200 hover:border-red-600 transition-all overflow-hidden block">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/images/'.$news->image) }}" alt="{{ $news->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
                        
                        <!-- Share Icon -->
                        <div class="absolute top-4 right-4 z-10">
                            <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white/30 transition-colors" onclick="event.preventDefault(); shareNews({{ $news->id }}, '{{ $news->title }}');">
                                <i class='bx bx-share-alt text-white text-xl'></i>
                            </button>
                        </div>
                        
                        <!-- Date and Category -->
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-red-500 font-bold text-xs uppercase">
                                    @php
                                        $date = \Carbon\Carbon::parse($news->date);
                                        $diffDays = $date->diffInDays(now());
                                        if($diffDays == 0) {
                                            echo 'HARI INI';
                                        } elseif($diffDays == 1) {
                                            echo '1 HARI';
                                        } else {
                                            echo $diffDays . ' HARI';
                                        }
                                    @endphp
                                </span>
                                <span class="text-white font-semibold text-xs uppercase">{{ $news->category }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <div class="p-5 bg-white">
                        <h3 class="text-gray-900 font-bold text-base uppercase tracking-tight leading-tight line-clamp-2">
                            {{ $news->title }}
                        </h3>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Additional News Cards (if more than 5) -->
            @if($allNews->count() > 5)
            <div class="grid md:grid-cols-3 gap-8 mt-8">
                @foreach($allNews->skip(5) as $news)
                <a href="{{ route('news.detail', $news->id) }}" class="group relative bg-white border border-gray-200 hover:border-red-600 transition-all overflow-hidden block">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/images/'.$news->image) }}" alt="{{ $news->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
                        
                        <!-- Share Icon -->
                        <div class="absolute top-4 right-4 z-10">
                            <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white/30 transition-colors" onclick="event.preventDefault(); shareNews({{ $news->id }}, '{{ $news->title }}');">
                                <i class='bx bx-share-alt text-white text-xl'></i>
                            </button>
                        </div>
                        
                        <!-- Date and Category -->
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-red-500 font-bold text-xs uppercase">
                                    @php
                                        $date = \Carbon\Carbon::parse($news->date);
                                        $diffDays = $date->diffInDays(now());
                                        if($diffDays == 0) {
                                            echo 'HARI INI';
                                        } elseif($diffDays == 1) {
                                            echo '1 HARI';
                                        } else {
                                            echo $diffDays . ' HARI';
                                        }
                                    @endphp
                                </span>
                                <span class="text-white font-semibold text-xs uppercase">{{ $news->category }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <div class="p-5 bg-white">
                        <h3 class="text-gray-900 font-bold text-base uppercase tracking-tight leading-tight line-clamp-2">
                            {{ $news->title }}
                        </h3>
                    </div>
                </a>
                @endforeach
            </div>
            @endif

            <!-- Pagination -->
            @if($allNews->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $allNews->links() }}
            </div>
            @endif
            @else
            <div class="text-center text-gray-500 py-12">
                <p>Tidak ada berita tersedia saat ini.</p>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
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

