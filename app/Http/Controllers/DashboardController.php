<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\CacheService;
use Modules\Blogs\Models\Blog;
use Modules\Authors\Models\Author;
use Modules\Books\Models\Book;
use Modules\Videos\Models\Video;

class DashboardController extends Controller
{
    /**
     * Display dashboard analytics
     */
    public function index()
    {
        $stats = CacheService::getDashboardStats();

        // Additional analytics
        $analytics = [
            'monthly_blogs' => $this->getMonthlyCount(Blog::class),
            'monthly_authors' => $this->getMonthlyCount(Author::class),
            'monthly_books' => $this->getMonthlyCount(Book::class),
            'monthly_videos' => $this->getMonthlyCount(Video::class),
            'popular_tags' => $this->getPopularTags(),
            'popular_subjects' => $this->getPopularSubjects(),
            'scheduled_content' => $this->getScheduledContent(),
        ];

        return view('dashboard', array_merge($stats, $analytics));
    }

    /**
     * Get monthly count for a model
     */
    private function getMonthlyCount($model)
    {
        return $model::where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');
    }

    /**
     * Get popular blog tags
     */
    private function getPopularTags()
    {
        return Blog::whereNotNull('tag')
            ->selectRaw('tag, COUNT(*) as count')
            ->groupBy('tag')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'tag');
    }

    /**
     * Get popular book subjects
     */
    private function getPopularSubjects()
    {
        return Book::whereNotNull('subject')
            ->selectRaw('subject, COUNT(*) as count')
            ->groupBy('subject')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'subject');
    }

    /**
     * Get scheduled content
     */
    private function getScheduledContent()
    {
        return [
            'blogs' => Blog::scheduled()->count(),
            'videos' => Video::scheduled()->count(),
        ];
    }

    /**
     * Get analytics data as JSON (for API)
     */
    public function analytics()
    {
        return response()->json([
            'total_content' => [
                'blogs' => Blog::count(),
                'authors' => Author::count(),
                'books' => Book::count(),
                'videos' => Video::count(),
            ],
            'published_content' => [
                'blogs' => Blog::where('status', 1)->count(),
            ],
            'monthly_growth' => [
                'blogs' => $this->getMonthlyCount(Blog::class),
                'authors' => $this->getMonthlyCount(Author::class),
                'books' => $this->getMonthlyCount(Book::class),
                'videos' => $this->getMonthlyCount(Video::class),
            ],
            'popular_tags' => $this->getPopularTags(),
            'popular_subjects' => $this->getPopularSubjects(),
            'scheduled' => $this->getScheduledContent(),
        ]);
    }
}
