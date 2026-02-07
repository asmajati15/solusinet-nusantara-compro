@extends('layouts.app')

@section('title', $news->title . ' - Solusi Net Nusantara')

@section('content')
<!-- Header Section -->
<section class="relative pt-32 pb-12 overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ asset('storage/images/'.$news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/60 to-transparent"></div>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="mb-4">
                <a href="{{ route('news') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white transition-colors">
                    <i class='bx bx-arrow-back text-xl'></i>
                    <span>Kembali ke Berita</span>
                </a>
            </div>
            <div class="flex items-center gap-4 mb-4">
                <span class="text-red-500 font-bold text-sm uppercase">
                    @php
                        $date = \Carbon\Carbon::parse($news->date);
                        echo $date->format('d M Y');
                    @endphp
                </span>
                <span class="text-white/80 text-sm">•</span>
                <span class="text-white font-semibold text-sm uppercase">{{ $news->category }}</span>
            </div>
            <h1 class="text-4xl lg:text-5xl font-bold text-white mb-4 uppercase tracking-tight">
                {{ $news->title }}
            </h1>
        </div>
    </div>
</section>

<!-- News Detail Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Main Image -->
            <div class="mb-8">
                <img src="{{ asset('storage/images/'.$news->image) }}" alt="{{ $news->title }}" class="w-full h-auto rounded-lg shadow-lg">
            </div>

            <!-- Meta Information -->
            <div class="flex items-center gap-6 mb-8 pb-6 border-b border-gray-200">
                <div class="flex items-center gap-2">
                    <i class='bx bx-calendar text-red-600 text-xl'></i>
                    <span class="text-gray-600">{{ \Carbon\Carbon::parse($news->date)->format('d F Y') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class='bx bx-category text-red-600 text-xl'></i>
                    <span class="text-gray-600">{{ $news->category }}</span>
                </div>
                <div class="flex items-center gap-2 ml-auto">
                    <button onclick="shareNews({{ $news->id }}, '{{ $news->title }}')" class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white hover:bg-red-700 transition-colors rounded-lg">
                        <i class='bx bx-share-alt text-xl'></i>
                        <span>Bagikan</span>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="prose prose-lg max-w-none mb-12">
                <p class="text-gray-700 leading-relaxed text-lg">
                    {{ $news->title }}
                </p>
            </div>

            <!-- Related News Section -->
            @if($relatedNews->count() > 0)
            <div class="mt-16 pt-12 border-t border-gray-200">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Berita Terkait</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedNews as $related)
                    <a href="{{ route('news.detail', $related->id) }}" class="group relative bg-white border border-gray-200 hover:border-red-600 transition-all overflow-hidden block">
                        <div class="relative overflow-hidden">
                            <img src="{{ asset('storage/images/'.$related->image) }}" alt="{{ $related->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            
                            <!-- Date and Category -->
                            <div class="absolute bottom-0 left-0 right-0 p-3">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-red-500 font-bold text-xs uppercase">
                                        @php
                                            $relDate = \Carbon\Carbon::parse($related->date);
                                            $relDiffDays = $relDate->diffInDays(now());
                                            if($relDiffDays == 0) {
                                                echo 'HARI INI';
                                            } elseif($relDiffDays == 1) {
                                                echo '1 HARI';
                                            } else {
                                                echo $relDiffDays . ' HARI';
                                            }
                                        @endphp
                                    </span>
                                    <span class="text-white font-semibold text-xs uppercase">{{ $related->category }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Title -->
                        <div class="p-4 bg-white">
                            <h3 class="text-gray-900 font-bold text-sm uppercase tracking-tight leading-tight line-clamp-2">
                                {{ $related->title }}
                            </h3>
                        </div>
                    </a>
                    @endforeach
                </div>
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
        const url = window.location.href;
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

