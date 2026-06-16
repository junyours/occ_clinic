@extends('layouts.public')

@section('title', 'Digital Health Records System')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900 text-white min-h-[600px] flex items-center">
    <!-- Animated Background Blobs -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-0 w-72 md:w-96 h-72 md:h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-0 right-0 w-72 md:w-96 h-72 md:h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-72 md:w-96 h-72 md:h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative container-custom mx-auto px-4 py-12 md:py-20">
        <div class="text-center space-y-8 animate-fade-in">
            <!-- Large Animated Logo -->
            <div class="flex justify-center mb-8">
                <img src="{{ asset('images/occ-logo.png') }}" 
                     alt="OCC Logo" 
                     class="w-32 h-32 md:w-48 md:h-48 lg:w-56 lg:h-56 object-contain logo-clickable"
                     onclick="this.classList.add('logo-spin'); setTimeout(() => this.classList.remove('logo-spin'), 1000);"
                     style="filter: drop-shadow(0 10px 30px rgba(255, 255, 255, 0.3));">
            </div>
            
            <div class="space-y-4">
                <h1 class="text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight">
                    Opol Community College<br class="hidden md:block">
                    <span class="text-blue-200">Clinic Management System</span>
                </h1>
                <p class="text-base md:text-lg lg:text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
                    Your health, our priority. Experience modern healthcare management designed for students.
                </p>
            </div>
            
            @guest
                <div class="flex flex-col sm:flex-row justify-center gap-3 md:gap-4 pt-6">
                    <a href="{{ route('register') }}" 
                       class="btn-touch px-6 md:px-8 py-3 md:py-4 bg-green-500 hover:bg-green-600 text-white font-bold rounded-xl transition-all shadow-lg hover:shadow-2xl transform hover:-translate-y-1 flex items-center justify-center gap-3 group">
                        <svg class="w-5 h-5 md:w-6 md:h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Register Now</span>
                    </a>
                    <a href="{{ route('login') }}" 
                       class="btn-touch px-6 md:px-8 py-3 md:py-4 bg-white hover:bg-gray-50 text-blue-700 font-bold rounded-xl transition-all shadow-lg hover:shadow-2xl transform hover:-translate-y-1 flex items-center justify-center gap-3 group">
                        <svg class="w-5 h-5 md:w-6 md:h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Login</span>
                    </a>
                </div>
            @endguest
</section>

<!-- Latest News & Updates Section -->
@php
    $latestNews = \App\Models\News::where('is_published', true)
        ->orderBy('created_at', 'desc')
        ->limit(6)
        ->get();
@endphp

@if($latestNews->count() > 0)
<section class="py-8 md:py-16 bg-white">
    <div class="container-custom mx-auto px-4">
        <div class="text-center mb-8 md:mb-12">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900 mb-3">Latest News & Updates</h2>
            <p class="text-gray-600 text-sm md:text-base max-w-2xl mx-auto">Stay informed with the latest health updates and announcements</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach($latestNews as $news)
            <div class="bg-white rounded-xl md:rounded-2xl shadow-lg overflow-hidden card-hover animate-slide-up border border-gray-100" 
                 style="animation-delay: {{ $loop->index * 0.1 }}s">
                <!-- Image -->
                <div class="relative aspect-ratio-16-9">
                    @if($news->image)
                        <img src="{{ Storage::url($news->image) }}" 
                             alt="{{ $news->title }}" 
                             class="w-full h-full object-cover"
                             loading="lazy">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-4xl md:text-5xl opacity-50"></i>
                        </div>
                    @endif
                    
                    <!-- Date Badge -->
                    <div class="absolute top-3 left-3 bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs md:text-sm font-semibold shadow-lg">
                        {{ $news->created_at->format('M d') }}
                    </div>
                    
                    @if($news->is_featured)
                    <div class="absolute top-3 right-3 bg-yellow-500 text-white px-2 md:px-3 py-1.5 rounded-lg text-xs md:text-sm font-semibold shadow-lg">
                        <i class="fas fa-star"></i>
                        <span class="hidden sm:inline ml-1">Featured</span>
                    </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="p-4 md:p-6">
                    <!-- Meta -->
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-2 py-1 text-xs font-semibold rounded {{ $news->category_badge_color ?? 'bg-gray-200 text-gray-800' }}">
                            {{ ucfirst($news->category ?? 'general') }}
                        </span>
                        <span class="text-xs text-gray-500 flex items-center gap-1">
                            <i class="fas fa-eye"></i>
                            {{ $news->views ?? 0 }}
                        </span>
                    </div>

                    <!-- Title -->
                    <h3 class="text-base md:text-lg font-bold mb-2 text-gray-900 line-clamp-2 hover:text-blue-600 transition">
                        {{ $news->title }}
                    </h3>

                    <!-- Excerpt -->
                    <p class="text-sm text-gray-600 mb-4 line-clamp-3 leading-relaxed">
                        {{ Str::limit(strip_tags($news->content), 120) }}
                    </p>

                    <!-- Footer -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center text-xs text-gray-500">
                            <i class="fas fa-user-nurse mr-2"></i>
                            <span class="truncate">{{ $news->creator->first_name ?? 'Admin' }}</span>
                        </div>
                        <a href="{{ route('news.show', $news) }}" 
                           class="btn-touch text-blue-600 hover:text-blue-800 text-sm font-semibold flex items-center gap-2 transition group">
                            Read More
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($latestNews->count() >= 6)
        <div class="text-center mt-8 md:mt-12">
            <a href="{{ route('news.index') }}" 
               class="btn-touch inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                View All News
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>
@endif

<!-- Services Section -->
<section class="py-12 md:py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container-custom mx-auto px-4">
        <div class="text-center mb-8 md:mb-12">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900 mb-3">Our Services</h2>
            <p class="text-gray-600 text-sm md:text-base max-w-2xl mx-auto">Comprehensive health management solutions designed for student wellness</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            <!-- Digital Records -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 md:p-8 rounded-2xl shadow-lg card-hover animate-slide-up border border-blue-100">
                <div class="text-blue-600 mb-4">
                    <i class="fas fa-clipboard-list text-5xl md:text-6xl"></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-900">Digital Health Records</h3>
                <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                    Secure and accessible digital health records for all students with real-time updates and easy management.
                </p>
            </div>

            <!-- Appointment Scheduling -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 md:p-8 rounded-2xl shadow-lg card-hover animate-slide-up border border-green-100" style="animation-delay: 0.1s">
                <div class="text-green-600 mb-4">
                    <i class="fas fa-calendar-check text-5xl md:text-6xl"></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-900">Easy Appointment Booking</h3>
                <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                    Schedule clinic visits online with our healthcare professionals. Simple, fast, and convenient.
                </p>
            </div>

            <!-- Health Monitoring -->
            <div class="bg-gradient-to-br from-red-50 to-pink-50 p-6 md:p-8 rounded-2xl shadow-lg card-hover animate-slide-up border border-red-100" style="animation-delay: 0.2s">
                <div class="text-red-600 mb-4">
                    <i class="fas fa-heartbeat text-5xl md:text-6xl"></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-900">Health Monitoring</h3>
                <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                    Track and monitor your health status throughout your academic journey with comprehensive reports.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
@guest
<section class="py-12 md:py-20 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNncmlkKSIvPjwvc3ZnPg==')]"></div>
    </div>
    
    <div class="relative container-custom mx-auto px-4 text-center">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white mb-4 md:mb-6">
                Ready to Get Started?
            </h2>
            <p class="text-base md:text-lg lg:text-xl text-blue-100 mb-8 leading-relaxed">
                Join hundreds of students already managing their health records digitally. Create your account in minutes and experience modern healthcare management.
            </p>
            <a href="{{ route('register') }}" 
               class="btn-touch inline-flex items-center gap-3 bg-white text-blue-600 hover:bg-gray-50 px-8 md:px-12 py-4 md:py-5 rounded-xl font-bold transition-all transform hover:-translate-y-1 hover:shadow-2xl text-base md:text-lg">
                <span>Create Your Account Now</span>
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    </div>
</section>
@endguest
@endsection