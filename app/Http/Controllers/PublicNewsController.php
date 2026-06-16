<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class PublicNewsController extends Controller
{
    /**
     * Display a listing of published news articles
     */
    public function index(Request $request)
    {
        $query = News::published()->with('creator');

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('content', 'like', '%' . $searchTerm . '%');
            });
        }

        // Paginate results
        $news = $query->orderBy('created_at', 'desc')->paginate(9);
        
        // Get categories for filter dropdown
        $categories = News::getCategoryOptions();
        
        // Get featured news for highlighting
        $featuredNews = News::published()->featured()->recent(3)->get();

        return view('news.index', compact('news', 'categories', 'featuredNews'));
    }

    /**
     * Display the specified news article
     */
    public function show(News $news)
    {
        // Check if news is published (prevent viewing unpublished articles)
        if (!$news->is_published) {
            abort(404, 'News article not found.');
        }

        // Load the creator relationship
        $news->load('creator');
        
        // Increment view count
        $news->incrementViews();

        // Get related news articles (same category, excluding current article)
        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->where('category', $news->category)
            ->recent(3)
            ->get();

        return view('news.show', compact('news', 'relatedNews'));
    }

    /**
     * Increment view count for a news article (API endpoint)
     */
    public function view(News $news)
    {
        // Check if news is published
        if (!$news->is_published) {
            return response()->json(['error' => 'News article not found.'], 404);
        }

        // Increment view count
        $news->incrementViews();

        return response()->json([
            'success' => true,
            'views' => $news->views
        ]);
    }

    /**
     * Get news by category (API endpoint - optional)
     */
    public function byCategory($category)
    {
        $news = News::published()
            ->byCategory($category)
            ->with('creator')
            ->recent(10)
            ->get();

        return response()->json([
            'success' => true,
            'category' => $category,
            'news' => $news
        ]);
    }

    /**
     * Get featured news (API endpoint - optional)
     */
    public function featured()
    {
        $featuredNews = News::published()
            ->featured()
            ->with('creator')
            ->recent(6)
            ->get();

        return response()->json([
            'success' => true,
            'featured_news' => $featuredNews
        ]);
    }

    /**
     * Search news articles (API endpoint - optional)
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        $searchTerm = $request->input('q');

        $news = News::published()
            ->with('creator')
            ->where(function($query) use ($searchTerm) {
                $query->where('title', 'like', '%' . $searchTerm . '%')
                      ->orWhere('content', 'like', '%' . $searchTerm . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'search_term' => $searchTerm,
            'results' => $news
        ]);
    }

    /**
     * Get news article preview (for AJAX requests)
     */
    public function preview(News $news)
    {
        // Check if user has permission to preview (nurse or admin)
        if (!auth()->check() || (auth()->user()->role !== 'nurse' && auth()->user()->role !== 'admin')) {
            abort(403, 'Unauthorized action.');
        }

        $news->load('creator');

        $previewContent = view('news.partials.preview', compact('news'))->render();

        return response()->json([
            'success' => true,
            'content' => $previewContent
        ]);
    }

    /**
     * Get trending news articles
     */
    public function trending()
    {
        $trendingNews = News::published()
            ->with('creator')
            ->orderBy('views', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'trending_news' => $trendingNews
        ]);
    }

    /**
     * Get news statistics for dashboard
     */
    public function stats()
    {
        $stats = News::getStats();

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }
}