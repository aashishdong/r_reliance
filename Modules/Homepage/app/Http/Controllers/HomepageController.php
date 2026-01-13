<?php

namespace Modules\Homepage\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\Testimonial;
use Modules\Homepage\Models\Partner;
use Modules\Homepage\Models\ImpactStat;
use Modules\Homepage\Models\SocialMedia;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    // Testimonials
    public function getTestimonials()
    {
        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('display_order')
            ->get()
            ->map(function ($testimonial) {
                return [
                    'id' => $testimonial->id,
                    'name' => $testimonial->name,
                    'role' => $testimonial->role,
                    'organization' => $testimonial->organization,
                    'content' => $testimonial->content,
                    'photo' => $testimonial->photo ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop',
                    'rating' => $testimonial->rating,
                ];
            });

        return response()->json($testimonials);
    }

    // Partners
    public function getPartners()
    {
        $partners = Partner::where('is_active', true)
            ->orderBy('display_order')
            ->get()
            ->map(function ($partner) {
                return [
                    'id' => $partner->id,
                    'name' => $partner->name,
                    'logo' => $partner->logo ?? 'https://via.placeholder.com/200x100?text=' . urlencode($partner->name),
                    'website' => $partner->website,
                    'description' => $partner->description,
                ];
            });

        return response()->json($partners);
    }

    // Impact Stats
    public function getImpactStats()
    {
        $stats = ImpactStat::where('is_active', true)
            ->orderBy('display_order')
            ->get()
            ->map(function ($stat) {
                return [
                    'id' => $stat->id,
                    'title' => $stat->title,
                    'value' => $stat->value,
                    'unit' => $stat->unit,
                    'icon' => $stat->icon,
                    'description' => $stat->description,
                ];
            });

        return response()->json($stats);
    }

    // Social Media
    public function getSocialMedia()
    {
        $socialMedia = SocialMedia::where('is_active', true)
            ->orderBy('display_order')
            ->get()
            ->map(function ($social) {
                return [
                    'id' => $social->id,
                    'platform' => $social->platform,
                    'url' => $social->url,
                    'icon' => $social->icon,
                ];
            });

        return response()->json($socialMedia);
    }

    // Get all homepage data in one call
    public function getHomepageData()
    {
        return response()->json([
            'testimonials' => json_decode($this->getTestimonials()->getContent()),
            'partners' => json_decode($this->getPartners()->getContent()),
            'impact_stats' => json_decode($this->getImpactStats()->getContent()),
            'social_media' => json_decode($this->getSocialMedia()->getContent()),
        ]);
    }
}
