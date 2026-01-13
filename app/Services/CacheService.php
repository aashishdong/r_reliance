<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    /**
     * Cache duration in seconds (1 hour)
     */
    const CACHE_DURATION = 3600;

    /**
     * Cache duration for frequently accessed data (5 minutes)
     */
    const SHORT_CACHE_DURATION = 300;

    /**
     * Cache duration for rarely changing data (24 hours)
     */
    const LONG_CACHE_DURATION = 86400;

    /**
     * Get or cache authors list for dropdowns
     */
    public static function getAuthors()
    {
        return Cache::remember('authors_list', self::LONG_CACHE_DURATION, function () {
            return \Modules\Authors\Models\Author::select('id', 'name', 'email')
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Get or cache blog categories/tags
     */
    public static function getBlogTags()
    {
        return Cache::remember('blog_tags', self::CACHE_DURATION, function () {
            return \Modules\Blogs\Models\Blog::whereNotNull('tag')
                ->distinct()
                ->pluck('tag');
        });
    }

    /**
     * Get or cache book classes
     */
    public static function getBookClasses()
    {
        return Cache::remember('book_classes', self::LONG_CACHE_DURATION, function () {
            return \Modules\Books\Models\Book::whereNotNull('class')
                ->distinct()
                ->pluck('class')
                ->sort()
                ->values();
        });
    }

    /**
     * Get or cache book subjects
     */
    public static function getBookSubjects()
    {
        return Cache::remember('book_subjects', self::LONG_CACHE_DURATION, function () {
            return \Modules\Books\Models\Book::whereNotNull('subject')
                ->distinct()
                ->pluck('subject')
                ->sort()
                ->values();
        });
    }

    /**
     * Get or cache dashboard statistics
     */
    public static function getDashboardStats()
    {
        return Cache::remember('dashboard_stats', self::SHORT_CACHE_DURATION, function () {
            return [
                'total_blogs' => \Modules\Blogs\Models\Blog::count(),
                'total_authors' => \Modules\Authors\Models\Author::count(),
                'total_books' => \Modules\Books\Models\Book::count(),
                'total_videos' => \Modules\Videos\Models\Video::count(),
                'recent_blogs' => \Modules\Blogs\Models\Blog::latest()->take(5)->get(),
                'recent_authors' => \Modules\Authors\Models\Author::latest()->take(5)->get(),
            ];
        });
    }

    /**
     * Clear all cache
     */
    public static function clearAll()
    {
        Cache::flush();
    }

    /**
     * Clear specific cache keys
     */
    public static function clearAuthorsCache()
    {
        Cache::forget('authors_list');
        Cache::forget('dashboard_stats');
    }

    public static function clearBlogsCache()
    {
        Cache::forget('blog_tags');
        Cache::forget('dashboard_stats');
    }

    public static function clearBooksCache()
    {
        Cache::forget('book_classes');
        Cache::forget('book_subjects');
        Cache::forget('dashboard_stats');
    }

    public static function clearVideosCache()
    {
        Cache::forget('dashboard_stats');
    }
}
