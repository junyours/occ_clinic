@extends('layouts.nurse-app')

@section('title', 'News Management')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-newspaper text-blue-600"></i>
                    News Management
                </h1>
                <p class="text-sm text-gray-600 mt-1">Manage your news articles and publications</p>
            </div>
            <a href="{{ route('nurse.news.create') }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold shadow-md hover:shadow-lg transition duration-200 transform hover:-translate-y-0.5">
                <i class="fas fa-plus mr-2"></i>
                Create News
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-fade-in">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                <p class="text-green-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-fade-in">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                <p class="text-red-800 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Articles -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-newspaper text-3xl opacity-80"></i>
                <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded">Total</span>
            </div>
            <p class="text-3xl font-bold mb-1">{{ $totalNews }}</p>
            <p class="text-sm opacity-90">Articles</p>
        </div>

        <!-- Published -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-eye text-3xl opacity-80"></i>
                <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded">Live</span>
            </div>
            <p class="text-3xl font-bold mb-1">{{ $publishedNews }}</p>
            <p class="text-sm opacity-90">Published</p>
        </div>

        <!-- Drafts -->
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-edit text-3xl opacity-80"></i>
                <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded">Pending</span>
            </div>
            <p class="text-3xl font-bold mb-1">{{ $draftNews }}</p>
            <p class="text-sm opacity-90">Drafts</p>
        </div>

        <!-- Featured -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition duration-200 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-star text-3xl opacity-80"></i>
                <span class="text-xs font-semibold bg-white bg-opacity-20 px-2 py-1 rounded">Special</span>
            </div>
            <p class="text-3xl font-bold mb-1">{{ $featuredNews }}</p>
            <p class="text-sm opacity-90">Featured</p>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Search -->
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" 
                       id="searchInput" 
                       placeholder="Search articles..."
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            </div>

            <!-- Category Filter -->
            <select id="categoryFilter" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">All Categories</option>
                <option value="general">📰 General</option>
                <option value="health">🏥 Health Tips</option>
                <option value="announcement">📢 Announcement</option>
                <option value="event">📅 Events</option>
            </select>

            <!-- Status Filter -->
            <div class="flex gap-2">
                <button class="filter-status flex-1 px-4 py-2.5 bg-blue-100 text-blue-700 rounded-lg font-medium transition hover:bg-blue-200 active" data-status="all">
                    All
                </button>
                <button class="filter-status flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium transition hover:bg-gray-200" data-status="published">
                    Published
                </button>
                <button class="filter-status flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium transition hover:bg-gray-200" data-status="draft">
                    Drafts
                </button>
            </div>
        </div>
    </div>

    <!-- Articles Grid/List -->
    @if($news->count() > 0)
        <!-- View Toggle -->
        <div class="flex justify-end mb-4">
            <div class="inline-flex rounded-lg border border-gray-300 bg-white p-1">
                <button id="gridView" class="px-4 py-2 rounded-md bg-blue-100 text-blue-700 font-medium transition">
                    <i class="fas fa-th mr-2"></i>Grid
                </button>
                <button id="listView" class="px-4 py-2 rounded-md text-gray-700 font-medium transition">
                    <i class="fas fa-list mr-2"></i>List
                </button>
            </div>
        </div>

        <!-- Grid View (Default) -->
        <div id="newsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            @foreach($news as $item)
                <div class="news-item bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition duration-200 transform hover:-translate-y-1" 
                     data-status="{{ $item->is_published ? 'published' : 'draft' }}"
                     data-category="{{ $item->category }}">
                    
                    <!-- Image -->
                    <div class="relative aspect-video bg-gray-100 overflow-hidden group">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" 
                                 alt="{{ $item->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-newspaper text-gray-300 text-5xl"></i>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $item->is_published ? 'bg-green-500 text-white' : 'bg-yellow-500 text-white' }}">
                                {{ $item->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>

                        @if($item->is_featured)
                            <div class="absolute top-3 right-3">
                                <span class="px-3 py-1 bg-purple-500 text-white rounded-full text-xs font-semibold flex items-center gap-1">
                                    <i class="fas fa-star"></i>
                                    Featured
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-5">
                        <!-- Category & Date -->
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-md text-xs font-medium">
                                {{ ucfirst($item->category) }}
                            </span>
                            <span class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-clock"></i>
                                {{ $item->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 hover:text-blue-600 transition">
                            {{ $item->title }}
                        </h3>

                        <!-- Excerpt -->
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                            {{ Str::limit(strip_tags($item->excerpt ?: $item->content), 100) }}
                        </p>

                        <!-- Stats -->
                        <div class="flex items-center gap-4 text-xs text-gray-500 mb-4 pb-4 border-b border-gray-200">
                            <span class="flex items-center gap-1">
                                <i class="fas fa-eye"></i>
                                {{ $item->views }}
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="fas fa-calendar"></i>
                                {{ $item->created_at->format('M d, Y') }}
                            </span>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2">
                            <button class="preview-news flex-1 px-3 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-sm font-medium transition" 
                                    data-id="{{ $item->id }}">
                                <i class="fas fa-eye mr-1"></i>
                                Preview
                            </button>
                            <a href="{{ route('nurse.news.edit', $item->id) }}" 
                               class="flex-1 px-3 py-2 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 rounded-lg text-sm font-medium transition text-center">
                                <i class="fas fa-edit mr-1"></i>
                                Edit
                            </a>
                            <button class="toggle-featured px-3 py-2 {{ $item->is_featured ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }} hover:bg-purple-100 hover:text-purple-700 rounded-lg text-sm font-medium transition" 
                                    data-id="{{ $item->id }}"
                                    data-featured="{{ $item->is_featured }}">
                                <i class="fas fa-star"></i>
                            </button>
                            <button class="delete-news px-3 py-2 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg text-sm font-medium transition" 
                                    data-id="{{ $item->id }}"
                                    data-title="{{ $item->title }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
            <p class="text-sm text-gray-600">
                Showing {{ $news->firstItem() }} to {{ $news->lastItem() }} of {{ $news->total() }} articles
            </p>
            <div class="flex gap-2">
                {{ $news->links() }}
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-full mb-6">
                <i class="fas fa-newspaper text-blue-600 text-4xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No News Articles Yet</h3>
            <p class="text-gray-600 mb-6 max-w-md mx-auto">
                Get started by creating your first news article to share important updates with students and staff.
            </p>
            <a href="{{ route('nurse.news.create') }}" 
               class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-md hover:shadow-lg transition">
                <i class="fas fa-plus mr-2"></i>
                Create Your First Article
            </a>
        </div>
    @endif
</div>

<!-- Preview Modal -->
<div id="previewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-white">Article Preview</h3>
                <button id="closePreview" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div id="previewContent" class="p-6 overflow-y-auto max-h-[calc(90vh-180px)]">
                <div class="flex items-center justify-center py-12">
                    <i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex gap-3 justify-end border-t">
                <button id="closePreviewBtn" class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition">
                    Close
                </button>
                <a href="#" id="editPreviewBtn" class="px-6 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium transition">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="bg-red-600 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white">Confirm Delete</h3>
                <button id="closeDelete" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="flex items-start gap-4 mb-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium mb-2">
                            Are you sure you want to delete <strong id="deleteNewsTitle"></strong>?
                        </p>
                        <p class="text-sm text-gray-600">
                            This action cannot be undone. The article will be permanently removed.
                        </p>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex gap-3 justify-end rounded-b-2xl">
                <button id="cancelDelete" class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition">
                        <i class="fas fa-trash mr-2"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter status buttons
    const filterButtons = document.querySelectorAll('.filter-status');
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(btn => {
                btn.classList.remove('active', 'bg-blue-100', 'text-blue-700');
                btn.classList.add('bg-gray-100', 'text-gray-700');
            });
            this.classList.add('active', 'bg-blue-100', 'text-blue-700');
            this.classList.remove('bg-gray-100', 'text-gray-700');
            filterNews();
        });
    });

    // Search and category filter
    document.getElementById('searchInput').addEventListener('input', filterNews);
    document.getElementById('categoryFilter').addEventListener('change', filterNews);

    function filterNews() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const category = document.getElementById('categoryFilter').value;
        const status = document.querySelector('.filter-status.active').dataset.status;
        
        document.querySelectorAll('.news-item').forEach(item => {
            const title = item.querySelector('h3').textContent.toLowerCase();
            const itemCategory = item.dataset.category;
            const itemStatus = item.dataset.status;
            
            const matchesSearch = !searchTerm || title.includes(searchTerm);
            const matchesCategory = !category || itemCategory === category;
            const matchesStatus = status === 'all' || itemStatus === status;
            
            item.style.display = (matchesSearch && matchesCategory && matchesStatus) ? 'block' : 'none';
        });
    }

    // Preview modal
    const previewModal = document.getElementById('previewModal');
    const closePreview = document.getElementById('closePreview');
    const closePreviewBtn = document.getElementById('closePreviewBtn');
    const previewContent = document.getElementById('previewContent');
    const editPreviewBtn = document.getElementById('editPreviewBtn');

    document.querySelectorAll('.preview-news').forEach(button => {
        button.addEventListener('click', function() {
            const newsId = this.dataset.id;
            previewModal.classList.remove('hidden');
            
            fetch(`/nurse/news/${newsId}/preview`)
                .then(res => res.json())
                .then(data => {
                    previewContent.innerHTML = data.content;
                    editPreviewBtn.href = `/nurse/news/${newsId}/edit`;
                })
                .catch(() => {
                    previewContent.innerHTML = '<div class="text-center text-red-600">Failed to load preview</div>';
                });
        });
    });

    closePreview.addEventListener('click', () => previewModal.classList.add('hidden'));
    closePreviewBtn.addEventListener('click', () => previewModal.classList.add('hidden'));

    // Delete modal
    const deleteModal = document.getElementById('deleteModal');
    const closeDelete = document.getElementById('closeDelete');
    const cancelDelete = document.getElementById('cancelDelete');

    document.querySelectorAll('.delete-news').forEach(button => {
        button.addEventListener('click', function() {
            const newsId = this.dataset.id;
            const newsTitle = this.dataset.title;
            document.getElementById('deleteNewsTitle').textContent = newsTitle;
            document.getElementById('deleteForm').action = `/nurse/news/${newsId}`;
            deleteModal.classList.remove('hidden');
        });
    });

    closeDelete.addEventListener('click', () => deleteModal.classList.add('hidden'));
    cancelDelete.addEventListener('click', () => deleteModal.classList.add('hidden'));

    // Toggle featured
    document.querySelectorAll('.toggle-featured').forEach(button => {
        button.addEventListener('click', function() {
            const newsId = this.dataset.id;
            const isFeatured = this.dataset.featured === '1';
            
            fetch(`/nurse/news/${newsId}/toggle-featured`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(() => location.reload());
        });
    });
});
</script>
@endpush
@endsection