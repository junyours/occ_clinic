@extends('layouts.public')

@section('title', 'News & Updates')

@section('content')
<div class="py-6 md:py-8">
    <div class="container-custom mx-auto px-4">
        <!-- Page Header -->
        <div class="text-center mb-8 md:mb-12 animate-slide-down">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">News & Updates</h1>
            <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto">
                Stay informed with the latest health news, announcements, and updates from OCC Clinic
            </p>
        </div>

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl md:rounded-2xl shadow-lg p-4 md:p-6 mb-6 md:mb-8 animate-fade-in">
            <form action="{{ route('news.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <!-- Search Input -->
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search news articles..." 
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-field">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Category Filter -->
                <div class="w-full md:w-48">
                    <select name="category" 
                            onchange="this.form.submit()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-field">
                        <option value="">All Categories</option>
                        @foreach($categories as $value => $label)
                            <option value="{{ $value }}" {{ request('category') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Search Button -->
                <button type="submit" 
                        class="btn-touch px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    Search
                </button>
                
                <!-- Reset Button -->
                @if(request('search') || request('category'))
                    <a href="{{ route('news.index') }}" 
                       class="btn-touch px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Featured News Section -->
        @if($featuredNews->count() > 0 && !request('search') && !request('category'))
        <section class="mb-8 md:mb-12 animate-slide-up">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4 md:mb-6">Featured News</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach($featuredNews as $featured)
                <a href="{{ route('news.show', $featured) }}" 
                   class="bg-white rounded-xl shadow-lg overflow-hidden card-hover block group">
                    @if($featured->image)
                        <div class="aspect-ratio-16-9 overflow-hidden">
                            <img src="{{ asset('storage/' . $featured->image) }}" 
                                 alt="{{ $featured->title }}" 
                                 class="w-full h-full object-cover transition group-hover:scale-105"
                                 loading="lazy">
                        </div>
                    @else
                        <div class="aspect-ratio-16-9 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-4xl opacity-50"></i>
                        </div>
                    @endif
                    
                    <div class="p-4 md:p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                {{ ucfirst($featured->category) }}
                            </span>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                <i class="fas fa-star text-xs"></i>
                                Featured
                            </span>
                        </div>
                        
                        <h3 class="font-bold text-gray-900 mb-3 text-lg md:text-xl line-clamp-2 group-hover:text-blue-600 transition">
                            {{ $featured->title }}
                        </h3>
                        
                        <p class="text-gray-600 mb-4 line-clamp-2 text-sm md:text-base">
                            {{ Str::limit(strip_tags($featured->excerpt ?: $featured->content), 120) }}
                        </p>
                        
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar text-xs"></i>
                                <span>{{ $featured->created_at->format('M d, Y') }}</span>
                            </div>
                            <span class="text-blue-600 font-medium flex items-center gap-1 group-hover:gap-2 transition-all">
                                Read More
                                <i class="fas fa-arrow-right text-xs"></i>
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        <!-- All News Section -->
        <section class="animate-fade-in">
            <div class="flex items-center justify-between mb-4 md:mb-6">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    @if(request('search'))
                        Search Results for "{{ request('search') }}"
                    @elseif(request('category'))
                        {{ $categories[request('category')] ?? 'Category' }} News
                    @else
                        Latest News
                    @endif
                </h2>
                
                @if($news->total() > 0)
                <p class="text-sm md:text-base text-gray-600">
                    {{ $news->total() }} article{{ $news->total() > 1 ? 's' : '' }} found
                </p>
                @endif
            </div>

            @if($news->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach($news as $article)
                <a href="{{ route('news.show', $article) }}" 
                   class="bg-white rounded-xl shadow-md overflow-hidden card-hover block group">
                    @if($article->image)
                        <div class="aspect-ratio-16-9 overflow-hidden">
                            <img src="{{ asset('storage/' . $article->image) }}" 
                                 alt="{{ $article->title }}" 
                                 class="w-full h-full object-cover transition group-hover:scale-105"
                                 loading="lazy">
                        </div>
                    @else
                        <div class="aspect-ratio-16-9 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-3xl opacity-50"></i>
                        </div>
                    @endif
                    
                    <div class="p-4 md:p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-semibold">
                                {{ ucfirst($article->category) }}
                            </span>
                            @if($article->is_featured)
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">
                                <i class="fas fa-star"></i>
                            </span>
                            @endif
                        </div>
                        
                        <h3 class="font-semibold text-gray-900 mb-3 text-base md:text-lg line-clamp-2 group-hover:text-blue-600 transition">
                            {{ $article->title }}
                        </h3>
                        
                        <p class="text-gray-600 mb-4 line-clamp-2 text-sm">
                            {{ Str::limit(strip_tags($article->excerpt ?: $article->content), 100) }}
                        </p>
                        
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $article->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-eye"></i>
                                    {{ $article->views ?? 0 }}
                                </span>
                                <span class="text-blue-600 font-medium flex items-center gap-1 group-hover:gap-2 transition-all">
                                    Read
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($news->hasPages())
            <div class="mt-8 md:mt-12">
                {{ $news->links() }}
            </div>
            @endif

            @else
            <!-- No Results -->
            <div class="text-center py-12 md:py-16 bg-white rounded-xl shadow-lg">
                <i class="fas fa-newspaper text-gray-300 text-5xl md:text-6xl mb-4"></i>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-2">No articles found</h3>
                <p class="text-gray-600 mb-6 max-w-md mx-auto">
                    @if(request('search'))
                        No news articles match your search criteria. Try different keywords or browse all categories.
                    @elseif(request('category'))
                        No articles found in this category yet.
                    @else
                        No news articles have been published yet. Please check back later.
                    @endif
                </p>
                @if(request('search') || request('category'))
                <a href="{{ route('news.index') }}" 
                   class="btn-touch inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    <i class="fas fa-arrow-left"></i>
                    Back to All News
                </a>
                @endif
            </div>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit form when category changes on mobile
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.querySelector('select[name="category"]');
        if (categorySelect && window.innerWidth < 768) {
            categorySelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
    });

    // Add loading state to search form
    const searchForm = document.querySelector('form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Searching...';
            }
        });
    }
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Custom pagination styles */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .pagination .page-item {
        list-style: none;
    }

    .pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #6b7280;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .pagination .page-link:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
        color: #374151;
    }

    .pagination .page-item.active .page-link {
        background-color: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
        background-color: #f9fafb;
    }

    @media (max-width: 640px) {
        .pagination {
            flex-wrap: wrap;
            gap: 4px;
        }
        
        .pagination .page-link {
            min-width: 36px;
            height: 36px;
            font-size: 0.875rem;
        }
    }
</style>
@endpush