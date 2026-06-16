@extends('layouts.nurse-app')

@section('title', 'Edit News - ' . $news->title)

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-edit text-blue-600"></i>
                    Edit News Article
                </h1>
                <p class="text-sm text-gray-600 mt-1">Update your article: "{{ Str::limit($news->title, 50) }}"</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('news.show', $news) }}" 
                   target="_blank"
                   class="inline-flex items-center justify-center px-4 py-2 bg-green-100 hover:bg-green-200 text-green-700 rounded-lg transition duration-200">
                    <i class="fas fa-eye mr-2"></i>
                    <span class="hidden sm:inline">View Live</span>
                    <span class="sm:hidden">View</span>
                </a>
                <a href="{{ route('nurse.news.index') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <span class="hidden sm:inline">Back to News</span>
                    <span class="sm:hidden">Back</span>
                </a>
            </div>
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

    <!-- Main Form -->
    <form action="{{ route('nurse.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" id="newsForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="image_processed" id="imageProcessed" value="0">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Title Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        Article Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ old('title', $news->title) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('title') border-red-500 @enderror"
                           placeholder="Enter a compelling title..."
                           required
                           maxlength="255">
                    <div class="flex justify-between items-center mt-2">
                        @error('title')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @else
                            <span class="text-xs text-gray-500">Make it catchy and informative</span>
                        @enderror
                        <span class="text-xs text-gray-500">
                            <span id="titleCounter">{{ strlen($news->title) }}</span>/255
                        </span>
                    </div>
                </div>

                <!-- Excerpt Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <label for="excerpt" class="block text-sm font-semibold text-gray-700">
                                Article Summary <span class="text-gray-400 text-xs font-normal">(Optional but Recommended)</span>
                            </label>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-info-circle text-blue-500 mr-1"></i>
                                This appears in news feeds and search results
                            </p>
                        </div>
                    </div>
                    <textarea id="excerpt" 
                              name="excerpt" 
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none @error('excerpt') border-red-500 @enderror"
                              placeholder="Write a brief, engaging summary that will make readers want to read more...">{{ old('excerpt', $news->excerpt) }}</textarea>
                    <div class="flex justify-between items-center mt-2">
                        @error('excerpt')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @else
                            <span class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-check-circle text-green-500"></i>
                                Great for SEO and social media sharing
                            </span>
                        @enderror
                        <span class="text-xs text-gray-500">
                            <span id="excerptCounter">{{ strlen($news->excerpt) }}</span>/500
                        </span>
                    </div>
                </div>

                <!-- Content Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                        Article Content <span class="text-red-500">*</span>
                    </label>
                    <textarea id="content" 
                              name="content" 
                              rows="12"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('content') border-red-500 @enderror"
                              placeholder="Write your article content here..."
                              required>{{ old('content', $news->content) }}</textarea>
                    @error('content')
                        <span class="text-sm text-red-600 mt-2 block">{{ $message }}</span>
                    @endif
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-200">
                        <span class="text-xs text-gray-500">
                            <i class="fas fa-lightbulb text-yellow-500 mr-1"></i>
                            Tip: Use clear paragraphs and proper formatting
                        </span>
                        <span class="text-sm font-medium text-blue-600">
                            <i class="fas fa-file-word mr-1"></i>
                            <span id="contentLength">{{ str_word_count(strip_tags($news->content)) }}</span> words
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right Column - Settings -->
            <div class="space-y-6">
                <!-- Featured Image Card -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl shadow-sm border-2 border-blue-200 p-6">
                    <h3 class="text-sm font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-image text-blue-600"></i>
                        Featured Image
                        <span class="ml-auto text-xs font-normal text-gray-500">(Optional)</span>
                    </h3>
                    
                    <div class="space-y-4">
                        <!-- Modern Image Preview with Drag & Drop -->
                        <div id="imagePreviewContainer" class="relative">
                            <div id="imagePreview" 
                                 class="relative aspect-video bg-white rounded-xl border-2 border-dashed border-blue-300 overflow-hidden group cursor-pointer hover:border-blue-500 transition-all duration-300"
                                 ondrop="handleDrop(event)" 
                                 ondragover="handleDragOver(event)"
                                 ondragleave="handleDragLeave(event)"
                                 onclick="document.getElementById('image').click()">
                                 
                                @if($news->image)
                                    <img src="{{ asset('storage/' . $news->image) }}" 
                                         alt="{{ $news->title }}" 
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    <div class="absolute bottom-2 right-2 bg-white px-2 py-1 rounded text-xs font-medium text-gray-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        Current Image
                                    </div>
                                @else
                                    <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 group-hover:text-blue-500 transition-colors p-4">
                                        <div class="w-16 h-16 mb-3 rounded-full bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                                            <i class="fas fa-cloud-upload-alt text-3xl text-blue-600"></i>
                                        </div>
                                        <p class="text-sm font-medium text-gray-700 mb-1">Drop your image here</p>
                                        <p class="text-xs text-gray-500 text-center">or click to browse</p>
                                        <p class="text-xs text-blue-600 mt-2 font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Any image size accepted - We'll optimize it automatically
                                        </p>
                                    </div>
                                @endif
                                
                                <!-- Loading Overlay -->
                                <div id="imageLoading" class="hidden absolute inset-0 bg-white bg-opacity-90 flex items-center justify-center">
                                    <div class="text-center">
                                        <i class="fas fa-spinner fa-spin text-3xl text-blue-600 mb-2"></i>
                                        <p class="text-sm text-gray-600">Processing image...</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Image Info Bar -->
                            <div id="imageInfo" class="{{ $news->image ? '' : 'hidden' }} mt-3 p-3 bg-white rounded-lg border border-blue-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-file-image text-blue-600"></i>
                                        <div>
                                            <p id="imageName" class="text-sm font-medium text-gray-700">
                                                {{ $news->image ? basename($news->image) : 'No image selected' }}
                                            </p>
                                            <p id="imageSize" class="text-xs text-gray-500">
                                                @if($news->image)
                                                    Current image
                                                @else
                                                    No image selected
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        @if($news->image)
                                        <button type="button" 
                                                id="removeImageBtn"
                                                class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-sm font-medium transition-colors flex items-center gap-1">
                                            <i class="fas fa-times"></i>
                                            Remove
                                        </button>
                                        @endif
                                        <input type="hidden" name="remove_image" id="removeImage" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden File Input -->
                        <input type="file" 
                               id="image" 
                               name="image" 
                               accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" 
                               class="hidden"
                               @error('image') invalid @enderror>
                        
                        @error('image')
                            <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-sm text-red-600 flex items-center gap-2">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            </div>
                        @enderror
                        
                        <!-- Tips -->
                        <div class="p-4 bg-white rounded-lg border border-blue-200">
                            <p class="text-xs font-semibold text-gray-700 mb-2 flex items-center gap-1">
                                <i class="fas fa-magic text-purple-500"></i>
                                Smart Image Processing
                            </p>
                            <ul class="text-xs text-gray-600 space-y-1">
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check text-green-500 mt-0.5"></i>
                                    <span><strong>Any size accepted:</strong> We'll automatically optimize large images</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check text-green-500 mt-0.5"></i>
                                    <span><strong>Recommended:</strong> 1200×630px (16:9 ratio)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check text-green-500 mt-0.5"></i>
                                    <span><strong>Formats:</strong> JPG, PNG, GIF, WebP</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-bolt text-yellow-500 mt-0.5"></i>
                                    <span>Large images are automatically compressed for better performance</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Publish Settings Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-cog text-blue-600"></i>
                        Settings
                    </h3>
                    
                    <div class="space-y-4">
                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                                Category
                            </label>
                            <select id="category" 
                                    name="category" 
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('category') border-red-500 @enderror">
                                <option value="">Select Category</option>
                                <option value="general" {{ old('category', $news->category) == 'general' ? 'selected' : '' }}>
                                    📰 General
                                </option>
                                <option value="health" {{ old('category', $news->category) == 'health' ? 'selected' : '' }}>
                                    🏥 Health Tips
                                </option>
                                <option value="announcement" {{ old('category', $news->category) == 'announcement' ? 'selected' : '' }}>
                                    📢 Announcement
                                </option>
                                <option value="event" {{ old('category', $news->category) == 'event' ? 'selected' : '' }}>
                                    📅 Events
                                </option>
                            </select>
                            @error('category')
                                <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Publish Immediately -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <label for="is_published" class="text-sm font-medium text-gray-700 cursor-pointer">
                                    Publish Article
                                </label>
                                <p class="text-xs text-gray-500 mt-1">Make article visible to everyone</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" 
                                       id="is_published" 
                                       name="is_published" 
                                       value="1" 
                                       class="sr-only peer"
                                       {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <!-- Featured -->
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg border border-yellow-200">
                            <div class="flex-1">
                                <label for="featured" class="text-sm font-medium text-gray-700 cursor-pointer flex items-center gap-2">
                                    <i class="fas fa-star text-yellow-500"></i>
                                    Featured Article
                                </label>
                                <p class="text-xs text-gray-500 mt-1">Highlight on homepage</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" 
                                       id="featured" 
                                       name="featured" 
                                       value="1" 
                                       class="sr-only peer"
                                       {{ old('featured', $news->is_featured) ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-yellow-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Article Stats -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl shadow-sm border border-green-200 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-green-600"></i>
                        Article Performance
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                            <span class="text-sm text-gray-600">Total Views</span>
                            <span class="text-lg font-bold text-green-600">{{ $news->views }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                            <span class="text-sm text-gray-600">Created</span>
                            <span class="text-sm font-semibold text-gray-700">{{ $news->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                            <span class="text-sm text-gray-600">Last Updated</span>
                            <span class="text-sm font-semibold text-gray-700">{{ $news->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="space-y-3">
                        <button type="submit" 
                                id="saveBtn"
                                class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold shadow-md hover:shadow-lg transition duration-200 transform hover:-translate-y-0.5">
                            <i class="fas fa-save mr-2"></i>
                            Update Article
                        </button>

                        <button type="button" 
                                id="previewBtn"
                                class="w-full px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition duration-200">
                            <i class="fas fa-eye mr-2"></i>
                            Preview Changes
                        </button>

                        <a href="{{ route('nurse.news.index') }}" 
                           class="block w-full px-4 py-3 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg font-medium transition duration-200 text-center border border-red-200">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>

                        <!-- Delete Button -->
                        <button type="button" 
                                id="deleteBtn"
                                class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition duration-200 mt-4"
                                onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>
                            Delete Article
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-eye"></i>
                    Article Preview
                </h3>
                <button type="button" 
                        id="closePreview"
                        class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div id="previewContent" class="p-6 overflow-y-auto max-h-[calc(90vh-180px)]">
                <!-- Preview content will be inserted here -->
            </div>
            
            <!-- Modal Footer -->
            <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row gap-3 justify-end border-t">
                <button type="button" 
                        id="closePreviewBtn"
                        class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition">
                    Close
                </button>
                <button type="button" 
                        onclick="document.getElementById('newsForm').submit()"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                    <i class="fas fa-save mr-2"></i>
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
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
                            Are you sure you want to delete <strong>"{{ $news->title }}"</strong>?
                        </p>
                        <p class="text-sm text-gray-600">
                            This action cannot be undone. The article will be permanently removed along with all its data.
                        </p>
                        <div class="mt-3 p-3 bg-red-50 rounded-lg border border-red-200">
                            <p class="text-xs text-red-700">
                                <strong>Warning:</strong> This article has been viewed {{ $news->views }} times. Deleting it will remove all view history.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex gap-3 justify-end rounded-b-2xl">
                <button id="cancelDelete" class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition">
                    Cancel
                </button>
                <form action="{{ route('nurse.news.destroy', $news->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition">
                        <i class="fas fa-trash mr-2"></i>Delete Article
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let hasUnsavedChanges = false;

    // Initialize CKEditor
    const editor = CKEDITOR.replace('content', {
        toolbar: [
            ['Bold', 'Italic', 'Underline'],
            ['NumberedList', 'BulletedList'],
            ['Link', 'Unlink'],
            ['Undo', 'Redo']
        ],
        height: 300,
        removePlugins: 'elementspath',
        resize_enabled: false
    });

    // Character counters
    const titleInput = document.getElementById('title');
    const excerptInput = document.getElementById('excerpt');
    const titleCounter = document.getElementById('titleCounter');
    const excerptCounter = document.getElementById('excerptCounter');
    const wordCount = document.getElementById('contentLength');

    titleInput.addEventListener('input', function() {
        titleCounter.textContent = this.value.length;
        hasUnsavedChanges = true;
    });

    excerptInput.addEventListener('input', function() {
        excerptCounter.textContent = this.value.length;
        hasUnsavedChanges = true;
    });

    editor.on('change', function() {
        const content = editor.getData();
        const textContent = content.replace(/<[^>]*>/g, '');
        const words = textContent.trim() ? textContent.trim().split(/\s+/).length : 0;
        wordCount.textContent = words;
        hasUnsavedChanges = true;
    });

    // Image handling (same as create page)
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const imageInfo = document.getElementById('imageInfo');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const removeImageInput = document.getElementById('removeImage');

    if (removeImageBtn) {
        removeImageBtn.addEventListener('click', function() {
            imagePreview.innerHTML = `
                <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 group-hover:text-blue-500 transition-colors p-4">
                    <div class="w-16 h-16 mb-3 rounded-full bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                        <i class="fas fa-cloud-upload-alt text-3xl text-blue-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-700 mb-1">Drop your image here</p>
                    <p class="text-xs text-gray-500 text-center">or click to browse</p>
                    <p class="text-xs text-blue-600 mt-2 font-medium">
                        <i class="fas fa-check-circle mr-1"></i>
                        Any image size accepted - We'll optimize it automatically
                    </p>
                </div>
            `;
            imageInfo.classList.add('hidden');
            removeImageInput.value = '1';
            hasUnsavedChanges = true;
        });
    }

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Remove the remove image flag if new image is uploaded
            removeImageInput.value = '0';
            // Handle image preview (simplified version)
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                    <img src="${e.target.result}" 
                         class="w-full h-full object-cover" 
                         alt="Preview">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-2 right-2 bg-white px-2 py-1 rounded text-xs font-medium text-gray-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        New Image
                    </div>
                `;
                imageInfo.classList.remove('hidden');
                hasUnsavedChanges = true;
            };
            reader.readAsDataURL(file);
        }
    });

    // Preview modal
    const previewBtn = document.getElementById('previewBtn');
    const previewModal = document.getElementById('previewModal');
    const closePreview = document.getElementById('closePreview');
    const closePreviewBtn = document.getElementById('closePreviewBtn');
    const previewContent = document.getElementById('previewContent');

    previewBtn.addEventListener('click', function() {
        const title = titleInput.value || 'Untitled Article';
        const excerpt = excerptInput.value;
        const content = editor.getData() || '<p>No content yet...</p>';
        const category = document.getElementById('category').selectedOptions[0].text;
        const imageSrc = imagePreview.querySelector('img')?.src || '{{ $news->image ? asset("storage/" . $news->image) : "" }}';

        previewContent.innerHTML = `
            <article class="prose max-w-none">
                ${imageSrc ? `<img src="${imageSrc}" class="w-full rounded-xl mb-6" alt="${title}">` : ''}
                <div class="mb-4">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                        ${category}
                    </span>
                    <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium ml-2">
                        Preview - Unsaved Changes
                    </span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-4">${title}</h1>
                ${excerpt ? `<p class="text-lg text-gray-600 mb-6">${excerpt}</p>` : ''}
                <hr class="my-6">
                <div class="text-gray-700 leading-relaxed">${content}</div>
                <div class="mt-8 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        This is a preview of your unsaved changes. The live article still shows the previous version.
                    </p>
                </div>
            </article>
        `;
        previewModal.classList.remove('hidden');
    });

    closePreview.addEventListener('click', () => previewModal.classList.add('hidden'));
    closePreviewBtn.addEventListener('click', () => previewModal.classList.add('hidden'));

    // Delete confirmation
    window.confirmDelete = function() {
        document.getElementById('deleteModal').classList.remove('hidden');
    };

    document.getElementById('closeDelete').addEventListener('click', function() {
        document.getElementById('deleteModal').classList.add('hidden');
    });

    document.getElementById('cancelDelete').addEventListener('click', function() {
        document.getElementById('deleteModal').classList.add('hidden');
    });

    // Form submission
    document.getElementById('newsForm').addEventListener('submit', function(e) {
        const title = titleInput.value.trim();
        const content = editor.getData().trim();

        if (!title || !content) {
            e.preventDefault();
            alert('Please fill in the title and content fields.');
            return;
        }

        hasUnsavedChanges = false;
        document.getElementById('saveBtn').innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
        document.getElementById('saveBtn').disabled = true;
    });

    // Unsaved changes warning
    window.addEventListener('beforeunload', function(e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Track changes in form fields
    const formFields = document.querySelectorAll('#newsForm input, #newsForm select, #newsForm textarea');
    formFields.forEach(field => {
        field.addEventListener('change', function() {
            hasUnsavedChanges = true;
        });
    });
});
</script>

<style>
@keyframes slide-in-right {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.animate-slide-in-right {
    animation: slide-in-right 0.3s ease-out;
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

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
}

.prose h3 {
    font-size: 1.25em;
    font-weight: bold;
    margin-top: 1.6em;
    margin-bottom: 0.6em;
    color: #111827;
}

.prose p {
    margin-bottom: 1.25em;
}

.prose ul, .prose ol {
    margin-bottom: 1.25em;
    padding-left: 1.625em;
}

.prose li {
    margin-bottom: 0.5em;
}

.prose strong {
    font-weight: 600;
    color: #111827;
}

.prose em {
    font-style: italic;
}

.prose a {
    color: #2563eb;
    text-decoration: underline;
}

.prose a:hover {
    color: #1d4ed8;
}
</style>
@endpush
@endsection