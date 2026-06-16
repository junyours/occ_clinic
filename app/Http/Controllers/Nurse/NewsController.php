<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of news articles (Nurse Management View)
     */
    public function index(Request $request)
    {
        $query = News::with('creator')->latest();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'published') {
                $query->published();
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        $news = $query->paginate(15);
        $categories = News::distinct()->pluck('category')->filter();

        // Get statistics for dashboard cards
        $totalNews = News::count();
        $publishedNews = News::where('is_published', true)->count();
        $draftNews = News::where('is_published', false)->count();
        $featuredNews = News::where('is_featured', true)->count();

        return view('nurse.news.index', compact('news', 'categories', 'totalNews', 'publishedNews', 'draftNews', 'featuredNews'));
    }

   /**
 * Show the form for creating a new news article
 */
public function create()
{
    $categories = News::distinct()->pluck('category')->filter();
    
    // Create an empty news object for the form
    $news = new News([
        'title' => '',
        'content' => '',
        'excerpt' => '',
        'category' => '',
        'is_published' => false,
        'is_featured' => false,
        'views' => 0
    ]);
    
    return view('nurse.news.create', compact('categories', 'news'));
}

    /**
     * Store a newly created news article
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480', // Increased to 20MB
            'is_published' => 'boolean',
            'featured' => 'boolean',
        ]);

        // Handle featured image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            // Generate unique filename
            $filename = 'news-' . time() . '-' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // Store image
            $validated['image'] = $image->storeAs('news', $filename, 'public');
        }

        // Map 'featured' to 'is_featured'
        $validated['is_featured'] = $request->boolean('featured');
        unset($validated['featured']);

        // Set defaults
        $validated['created_by'] = auth()->id();
        $validated['views'] = 0;

        // Set published_at if publishing
        if ($validated['is_published'] ?? false) {
            $validated['published_at'] = now();
        }

        $news = News::create($validated);

        return redirect()->route('nurse.news.index')
            ->with('success', 'News article created successfully!');
    }

    /**
     * Display the specified news article
     */
    public function show(News $news)
    {
        $news->load('creator');
        
        // Increment views count
        $news->increment('views');
        
        return view('nurse.news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified news article
     */
    public function edit(News $news)
    {
        $categories = News::distinct()->pluck('category')->filter();
        return view('nurse.news.edit', compact('news', 'categories'));
    }

    /**
     * Update the specified news article
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480', // Increased to 20MB
            'is_published' => 'boolean',
            'featured' => 'boolean',
        ]);

        // Handle featured image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            
            $image = $request->file('image');
            
            // Generate unique filename
            $filename = 'news-' . time() . '-' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            // Store new image
            $validated['image'] = $image->storeAs('news', $filename, 'public');
        } else {
            // Keep existing image if no new image uploaded
            $validated['image'] = $news->image;
        }

        // Map 'featured' to 'is_featured'
        $validated['is_featured'] = $request->boolean('featured');
        unset($validated['featured']);

        // Update published_at if publishing status changed
        if (($validated['is_published'] ?? false) && !$news->is_published) {
            $validated['published_at'] = now();
        } elseif (!($validated['is_published'] ?? false) && $news->is_published) {
            $validated['published_at'] = null;
        }

        $news->update($validated);

        return redirect()->route('nurse.news.index')
            ->with('success', 'News article updated successfully!');
    }

    /**
     * Remove the specified news article
     */
    public function destroy(News $news)
    {
        // Delete featured image if exists
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()->route('nurse.news.index')
            ->with('success', 'News article deleted successfully!');
    }

    /**
     * Toggle publish status
     */
    public function togglePublish(News $news)
    {
        $news->is_published = !$news->is_published;
        
        if ($news->is_published) {
            $news->published_at = now();
        } else {
            $news->published_at = null;
        }
        
        $news->save();

        $status = $news->is_published ? 'published' : 'unpublished';
        
        return back()->with('success', "News article {$status} successfully!");
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(News $news)
    {
        $news->is_featured = !$news->is_featured;
        $news->save();

        $status = $news->is_featured ? 'marked as featured' : 'unmarked as featured';
        
        return back()->with('success', "News article {$status} successfully!");
    }

    /**
     * Preview news article (AJAX)
     */
    public function preview(News $news)
    {
        $news->load('creator');
        
        $content = '
            <article>
                ' . ($news->image ? '<img src="' . Storage::url($news->image) . '" class="img-fluid rounded mb-4" alt="' . e($news->title) . '">' : '') . '
                <div class="mb-3">
                    <span class="badge badge-secondary">' . ucfirst(e($news->category)) . '</span>
                </div>
                <h3 class="mb-3">' . e($news->title) . '</h3>
                ' . ($news->excerpt ? '<div class="lead mb-4">' . e($news->excerpt) . '</div>' : '') . '
                <hr>
                <div class="news-content">' . $news->content . '</div>
                <div class="mt-4 p-3 bg-light rounded">
                    <small class="text-muted">
                        <i class="fas fa-user mr-1"></i> By ' . e($news->creator->first_name) . ' ' . e($news->creator->last_name) . ' 
                        <i class="fas fa-calendar ml-3 mr-1"></i> ' . ($news->published_at ? $news->published_at->format('M j, Y') : 'Draft') . '
                        <i class="fas fa-eye ml-3 mr-1"></i> ' . $news->views . ' views
                    </small>
                </div>
            </article>
        ';
        
        return response()->json(['content' => $content]);
    }

    /**
     * Bulk actions on news articles
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:news,id',
            'action' => 'required|in:publish,draft,delete,feature,unfeature'
        ]);

        $ids = $validated['ids'];
        $action = $validated['action'];

        try {
            switch ($action) {
                case 'publish':
                    News::whereIn('id', $ids)->update([
                        'is_published' => true,
                        'published_at' => now()
                    ]);
                    $message = 'Articles published successfully!';
                    break;
                    
                case 'draft':
                    News::whereIn('id', $ids)->update([
                        'is_published' => false,
                        'published_at' => null
                    ]);
                    $message = 'Articles moved to draft successfully!';
                    break;
                    
                case 'delete':
                    // Delete associated images first
                    $newsToDelete = News::whereIn('id', $ids)->get();
                    foreach ($newsToDelete as $newsItem) {
                        if ($newsItem->image) {
                            Storage::disk('public')->delete($newsItem->image);
                        }
                    }
                    
                    News::whereIn('id', $ids)->delete();
                    $message = 'Articles deleted successfully!';
                    break;
                    
                case 'feature':
                    News::whereIn('id', $ids)->update(['is_featured' => true]);
                    $message = 'Articles featured successfully!';
                    break;
                    
                case 'unfeature':
                    News::whereIn('id', $ids)->update(['is_featured' => false]);
                    $message = 'Articles unfeatured successfully!';
                    break;
                    
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid action'], 400);
            }

            return response()->json(['success' => true, 'message' => $message]);
            
        } catch (\Exception $e) {
            \Log::error('Bulk action failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Action failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get categories for AJAX requests
     */
    public function getCategories()
    {
        $categories = News::distinct()->pluck('category')->filter()->values();
        
        return response()->json($categories);
    }

    /**
     * Upload image via CKEditor
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB for inline images
        ]);

        if ($request->hasFile('upload')) {
            $image = $request->file('upload');
            $filename = 'ckeditor-' . time() . '-' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            $path = $image->storeAs('news/ckeditor', $filename, 'public');
            
            $url = Storage::url($path);
            
            return response()->json([
                'uploaded' => true,
                'url' => $url
            ]);
        }
        
        return response()->json(['uploaded' => false, 'error' => ['message' => 'Upload failed']], 400);
    }

    /**
     * Get news statistics for dashboard
     */
    public function getStats()
    {
        $totalNews = News::count();
        $publishedNews = News::where('is_published', true)->count();
        $draftNews = News::where('is_published', false)->count();
        $featuredNews = News::where('is_featured', true)->count();
        $recentNews = News::with('creator')
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'total' => $totalNews,
            'published' => $publishedNews,
            'draft' => $draftNews,
            'featured' => $featuredNews,
            'recent' => $recentNews
        ]);
    }
}