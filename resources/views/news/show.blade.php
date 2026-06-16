@extends('layouts.public')

@section('title', $news->title)

@section('content')
<div class="py-6 md:py-8">
    <div class="container-custom mx-auto px-4">
        <!-- Back Button -->
        <div class="mb-4 md:mb-6 animate-slide-down">
            <a href="{{ route('news.index') ?? url('/news') }}" 
               class="btn-touch inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium transition">
                <i class="fas fa-arrow-left"></i>
                <span>Back to News</span>
            </a>
        </div>

        <!-- Article Container -->
        <article class="bg-white rounded-xl md:rounded-2xl shadow-lg overflow-hidden animate-fade-in">
            <!-- Article Image - Full Width -->
            <div class="relative">
                @if($news->image)
                    <img src="{{ asset('storage/' . $news->image) }}" 
                         alt="{{ $news->title }}" 
                         class="w-full max-h-[600px] object-cover"
                         loading="eager">
                @else
                    <div class="w-full h-64 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                        <i class="fas fa-newspaper text-white text-5xl md:text-6xl opacity-50"></i>
                    </div>
                @endif
            </div>

            <!-- Article Header Info -->
            <div class="p-4 md:p-6 lg:p-8">
                <!-- Badges -->
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3 py-1 bg-blue-500 text-white rounded-full text-xs md:text-sm font-semibold">
                        {{ ucfirst($news->category) }}
                    </span>
                    @if($news->is_featured)
                    <span class="px-3 py-1 bg-yellow-500 text-white rounded-full text-xs md:text-sm font-semibold">
                        <i class="fas fa-star"></i>
                        <span class="ml-1">Featured</span>
                    </span>
                    @endif
                </div>
                
                <!-- Title -->
                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4 md:mb-6 leading-tight">
                    {{ $news->title }}
                </h1>
                
                <!-- Meta Info -->
                <div class="flex flex-wrap items-center gap-4 md:gap-6 text-gray-600 text-sm md:text-base mb-6 md:mb-8 border-b border-gray-200 pb-6">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-user-nurse text-blue-600"></i>
                        <span>{{ $news->creator->first_name ?? 'Admin' }} {{ $news->creator->last_name ?? '' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-calendar text-blue-600"></i>
                        <span>{{ $news->created_at->format('F d, Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock text-blue-600"></i>
                        <span>{{ $news->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-eye text-blue-600"></i>
                        <span>{{ $news->views ?? 0 }} views</span>
                    </div>
                    @php
                        $wordCount = str_word_count(strip_tags($news->content));
                        $readingTime = max(1, ceil($wordCount / 200));
                    @endphp
                    <div class="flex items-center gap-2">
                        <i class="fas fa-book-open text-blue-600"></i>
                        <span>{{ $readingTime }} min read</span>
                    </div>
                </div>

                <!-- Excerpt -->
                @if($news->excerpt)
                <div class="mb-6 md:mb-8 p-4 md:p-6 bg-blue-50 rounded-lg md:rounded-xl border border-blue-200 animate-slide-up">
                    <p class="text-base md:text-lg lg:text-xl text-gray-700 leading-relaxed italic">
                        "{{ $news->excerpt }}"
                    </p>
                </div>
                @endif

                <!-- Main Content -->
                <div class="prose prose-sm sm:prose md:prose-lg max-w-none mb-6 md:mb-8">
                    <div class="text-gray-700 leading-relaxed news-content">
                        {!! $news->content !!}
                    </div>
                </div>

                <!-- Tags -->
                <div class="pt-4 md:pt-6 border-t border-gray-200">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-semibold text-gray-700">Tags:</span>
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs md:text-sm">
                            {{ $news->category }}
                        </span>
                        @if($news->is_featured)
                        <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs md:text-sm">
                            featured
                        </span>
                        @endif
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs md:text-sm">
                            news
                        </span>
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="mt-4 md:mt-6 pt-4 md:pt-6 border-t border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Share this article:</h4>
                    <div class="flex flex-wrap gap-2 md:gap-3">
                        <button onclick="shareOnFacebook()" 
                                class="btn-touch flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition text-sm">
                            <i class="fab fa-facebook-f"></i>
                            <span class="hidden sm:inline">Share</span>
                        </button>
                        <button onclick="shareOnTwitter()" 
                                class="btn-touch flex items-center gap-2 px-4 py-2 bg-blue-400 hover:bg-blue-500 text-white rounded-lg transition text-sm">
                            <i class="fab fa-twitter"></i>
                            <span class="hidden sm:inline">Tweet</span>
                        </button>
                        <button onclick="shareOnLinkedIn()" 
                                class="btn-touch flex items-center gap-2 px-4 py-2 bg-blue-800 hover:bg-blue-900 text-white rounded-lg transition text-sm">
                            <i class="fab fa-linkedin-in"></i>
                            <span class="hidden sm:inline">Share</span>
                        </button>
                        <button onclick="copyArticleLink()" 
                                class="btn-touch flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition text-sm">
                            <i class="fas fa-link"></i>
                            <span class="hidden sm:inline">Copy Link</span>
                        </button>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related Articles -->
        @if($relatedNews->count() > 0)
        <section class="mt-8 md:mt-12 animate-slide-up">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4 md:mb-6">Related Articles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach($relatedNews as $related)
                <a href="{{ route('news.show', $related) }}" 
                   class="bg-white rounded-lg md:rounded-xl shadow-md overflow-hidden card-hover block group">
                    @if($related->image)
                        <div class="aspect-ratio-16-9 overflow-hidden">
                            <img src="{{ asset('storage/' . $related->image) }}" 
                                 alt="{{ $related->title }}" 
                                 class="w-full h-full object-cover transition group-hover:scale-105 duration-300"
                                 loading="lazy">
                        </div>
                    @else
                        <div class="aspect-ratio-16-9 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-3xl opacity-50"></i>
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium mb-2">
                            {{ ucfirst($related->category) }}
                        </span>
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 text-sm md:text-base group-hover:text-blue-600 transition">
                            {{ $related->title }}
                        </h3>
                        <p class="text-xs md:text-sm text-gray-600 mb-3 line-clamp-2">
                            {{ Str::limit(strip_tags($related->excerpt ?: $related->content), 80) }}
                        </p>
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>{{ $related->created_at->format('M d, Y') }}</span>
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

        <!-- Navigation Between Articles -->
        <div class="mt-8 md:mt-12 flex flex-col sm:flex-row gap-4 justify-between">
            @if($previousArticle = \App\Models\News::published()->where('id', '<', $news->id)->orderBy('id', 'desc')->first())
            <a href="{{ route('news.show', $previousArticle) }}" 
               class="btn-touch flex items-center gap-2 px-4 py-3 text-blue-600 hover:text-blue-800 font-medium transition group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                <div class="text-left">
                    <span class="text-xs text-gray-500 block">Previous Article</span>
                    <span class="text-sm font-semibold line-clamp-1">{{ $previousArticle->title }}</span>
                </div>
            </a>
            @else
            <div></div>
            @endif

            @if($nextArticle = \App\Models\News::published()->where('id', '>', $news->id)->orderBy('id', 'asc')->first())
            <a href="{{ route('news.show', $nextArticle) }}" 
               class="btn-touch flex items-center gap-2 px-4 py-3 text-blue-600 hover:text-blue-800 font-medium transition group text-right sm:text-left">
                <div class="text-right sm:text-left">
                    <span class="text-xs text-gray-500 block">Next Article</span>
                    <span class="text-sm font-semibold line-clamp-1">{{ $nextArticle->title }}</span>
                </div>
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </a>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function shareOnFacebook() {
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent("{{ $news->title }}");
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${title}`, '_blank', 'width=600,height=400');
    }

    function shareOnTwitter() {
        const text = encodeURIComponent("{{ $news->title }}");
        const url = encodeURIComponent(window.location.href);
        window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank', 'width=600,height=400');
    }

    function shareOnLinkedIn() {
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent("{{ $news->title }}");
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
    }

    function copyArticleLink() {
        const url = window.location.href;
        
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(() => {
                showToast('Article link copied to clipboard!', 'success');
            }).catch(() => {
                fallbackCopy(url);
            });
        } else {
            fallbackCopy(url);
        }
    }

    function fallbackCopy(url) {
        const textArea = document.createElement('textarea');
        textArea.value = url;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        textArea.style.top = '-999999px';
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            document.execCommand('copy');
            showToast('Article link copied to clipboard!', 'success');
        } catch (err) {
            showToast('Failed to copy link. Please try again.', 'error');
        }
        
        document.body.removeChild(textArea);
    }

    // Update view count when article is viewed
    document.addEventListener('DOMContentLoaded', function() {
        // Only count view if user hasn't viewed this article in current session
        const viewedArticles = JSON.parse(sessionStorage.getItem('viewedArticles') || '[]');
        
        if (!viewedArticles.includes({{ $news->id }})) {
            fetch('{{ route("news.view", $news->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            }).then(response => {
                if (response.ok) {
                    // Add to viewed articles in session storage
                    viewedArticles.push({{ $news->id }});
                    sessionStorage.setItem('viewedArticles', JSON.stringify(viewedArticles));
                }
            }).catch(error => {
                console.log('View count update error:', error);
            });
        }

        // Add smooth scrolling for anchor links in content
        document.querySelectorAll('.news-content a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Lazy load images in content
        const images = document.querySelectorAll('.news-content img');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => {
            if (!img.complete) {
                img.classList.add('lazy');
                imageObserver.observe(img);
            }
        });
    });

    // Add reading progress indicator
    document.addEventListener('DOMContentLoaded', function() {
        const progressBar = document.createElement('div');
        progressBar.className = 'fixed top-0 left-0 w-0 h-1 bg-blue-600 z-50 transition-all duration-150';
        progressBar.id = 'reading-progress';
        document.body.appendChild(progressBar);

        window.addEventListener('scroll', () => {
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight - windowHeight;
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const progress = (scrollTop / documentHeight) * 100;
            
            progressBar.style.width = `${progress}%`;
        }, { passive: true });
    });
</script>

<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Prose styling for article content */
    .prose {
        color: #374151;
        line-height: 1.75;
    }

    .prose h2 {
        font-size: 1.5em;
        font-weight: bold;
        margin-top: 2em;
        margin-bottom: 1em;
        color: #111827;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 0.5em;
    }

    .prose h3 {
        font-size: 1.25em;
        font-weight: bold;
        margin-top: 1.6em;
        margin-bottom: 0.6em;
        color: #111827;
    }

    .prose h4 {
        font-size: 1.1em;
        font-weight: 600;
        margin-top: 1.4em;
        margin-bottom: 0.5em;
        color: #374151;
    }

    .prose p {
        margin-bottom: 1.25em;
        line-height: 1.75;
    }

    .prose img {
        border-radius: 0.75rem;
        margin: 2em 0;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        max-width: 100%;
        height: auto;
    }

    .prose ul, .prose ol {
        margin-bottom: 1.25em;
        padding-left: 1.625em;
    }

    .prose li {
        margin-bottom: 0.5em;
        line-height: 1.75;
    }

    .prose blockquote {
        border-left: 4px solid #3b82f6;
        padding-left: 1.5em;
        margin: 2em 0;
        font-style: italic;
        color: #6b7280;
        background: #f8fafc;
        padding: 1.5em;
        border-radius: 0 0.5rem 0.5rem 0;
    }

    .prose code {
        background: #f3f4f6;
        padding: 0.25em 0.5em;
        border-radius: 0.375rem;
        font-size: 0.875em;
        color: #dc2626;
    }

    .prose pre {
        background: #1f2937;
        color: #f9fafb;
        padding: 1.5em;
        border-radius: 0.75rem;
        overflow-x: auto;
        margin: 2em 0;
    }

    .prose pre code {
        background: none;
        padding: 0;
        color: inherit;
    }

    .prose a {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
        border-bottom: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .prose a:hover {
        color: #1d4ed8;
        border-bottom-color: #3b82f6;
    }

    .prose table {
        width: 100%;
        border-collapse: collapse;
        margin: 2em 0;
    }

    .prose th, .prose td {
        border: 1px solid #e5e7eb;
        padding: 0.75em;
        text-align: left;
    }

    .prose th {
        background: #f9fafb;
        font-weight: 600;
    }

    /* Lazy loading for images */
    .news-content img.lazy {
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .news-content img:not(.lazy) {
        opacity: 1;
    }

    /* Responsive adjustments */
    @media (max-width: 640px) {
        .prose {
            font-size: 0.9375rem;
        }
        
        .prose h2 {
            font-size: 1.25em;
        }
        
        .prose h3 {
            font-size: 1.125em;
        }

        .prose blockquote {
            padding: 1em;
            margin: 1.5em 0;
        }

        .prose pre {
            padding: 1em;
        }
    }

    @media (max-width: 768px) {
        .prose img {
            border-radius: 0.5rem;
            margin: 1.5em 0;
        }
    }

    /* Print styles */
    @media print {
        .prose {
            font-size: 12pt;
            line-height: 1.6;
        }
        
        .prose a {
            color: #000;
            text-decoration: underline;
        }
        
        .prose img {
            max-width: 100% !important;
            height: auto !important;
        }
    }
</style>
@endpush