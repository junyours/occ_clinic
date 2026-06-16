<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class News extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'news';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'created_by',
        'title',
        'content',
        'image',
        'category',
        'is_published',
        'is_featured',
        'publish_date',
        'views'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'publish_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for arrays.
     */
    protected $hidden = [];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['formatted_date', 'short_content', 'read_time', 'category_badge_color'];

    // ============================================================================
    // RELATIONSHIPS
    // ============================================================================

    /**
     * Get the user who created this news article
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ============================================================================
    // QUERY SCOPES
    // ============================================================================

    /**
     * Scope to get only published articles
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->where(function($q) {
                        $q->whereNull('publish_date')
                          ->orWhere('publish_date', '<=', now());
                    });
    }

    /**
     * Scope to get only featured articles
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to get recent articles
     */
    public function scopeRecent($query, $limit = 6)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Scope to filter by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to search by title or content
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%");
        });
    }

    // ============================================================================
    // ACCESSORS (Getters)
    // ============================================================================

    /**
     * Get formatted creation date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at ? $this->created_at->format('M d, Y') : 'N/A';
    }

    /**
     * Get short content excerpt
     */
    public function getShortContentAttribute()
    {
        return \Str::limit(strip_tags($this->content), 150);
    }

    /**
     * Calculate estimated reading time
     */
    public function getReadTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200); // Average reading speed: 200 words per minute
        return $minutes . ' min read';
    }

    /**
     * Get category badge color for UI
     */
    public function getCategoryBadgeColorAttribute()
    {
        return match($this->category) {
            'health' => 'bg-green-100 text-green-800',
            'announcement' => 'bg-blue-100 text-blue-800',
            'event' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800', // general
        };
    }

    /**
     * Get full image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return \Storage::url($this->image);
        }
        return null;
    }

    // ============================================================================
    // MUTATORS (Setters)
    // ============================================================================

    /**
     * Set title with proper formatting
     */
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = ucfirst(trim($value));
    }

    /**
     * Set content with proper formatting
     */
    public function setContentAttribute($value)
    {
        $this->attributes['content'] = trim($value);
    }

    // ============================================================================
    // METHODS
    // ============================================================================

    /**
     * Increment view count
     */
    public function incrementViews()
    {
        $this->increment('views');
        return $this;
    }

    /**
     * Check if article is published
     */
    public function isPublished()
    {
        if (!$this->is_published) {
            return false;
        }

        if ($this->publish_date && $this->publish_date->isFuture()) {
            return false;
        }

        return true;
    }

    /**
     * Check if article can be edited
     */
    public function canBeEdited()
    {
        return true; // Add your logic here if needed
    }

    /**
     * Get related articles (same category)
     */
    public function getRelatedArticles($limit = 3)
    {
        return self::published()
            ->where('id', '!=', $this->id)
            ->where('category', $this->category)
            ->recent($limit)
            ->get();
    }

    /**
     * Publish the article
     */
    public function publish()
    {
        $this->update([
            'is_published' => true,
            'publish_date' => now()
        ]);
        return $this;
    }

    /**
     * Unpublish the article
     */
    public function unpublish()
    {
        $this->update(['is_published' => false]);
        return $this;
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured()
    {
        $this->update(['is_featured' => !$this->is_featured]);
        return $this;
    }

    // ============================================================================
    // STATIC METHODS
    // ============================================================================

    /**
     * Get available category options
     */
    public static function getCategoryOptions()
    {
        return [
            'general' => 'General',
            'health' => 'Health',
            'announcement' => 'Announcement',
            'event' => 'Event',
        ];
    }

    /**
     * Get category label
     */
    public function getCategoryLabel()
    {
        $categories = self::getCategoryOptions();
        return $categories[$this->category] ?? 'Unknown';
    }

    /**
     * Get most viewed articles
     */
    public static function getMostViewed($limit = 5)
    {
        return self::published()
            ->orderBy('views', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get latest articles
     */
    public static function getLatest($limit = 6)
    {
        return self::published()
            ->recent($limit)
            ->get();
    }

    /**
     * Get featured articles
     */
    public static function getFeatured($limit = 3)
    {
        return self::published()
            ->featured()
            ->recent($limit)
            ->get();
    }

    /**
     * Get statistics
     */
    public static function getStats()
    {
        return [
            'total' => self::count(),
            'published' => self::published()->count(),
            'featured' => self::featured()->count(),
            'drafts' => self::where('is_published', false)->count(),
            'total_views' => self::sum('views'),
            'by_category' => self::published()
                ->selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray(),
        ];
    }

    // ============================================================================
    // BOOT METHOD
    // ============================================================================

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        // When creating a new article
        static::creating(function ($news) {
            // Set default values if not provided
            if (!isset($news->views)) {
                $news->views = 0;
            }
        });

        // When deleting an article
        static::deleting(function ($news) {
            // Delete associated image if exists
            if ($news->image) {
                \Storage::disk('public')->delete($news->image);
            }
        });
    }
}