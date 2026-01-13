<?php

namespace Modules\Videos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasSlug;
use App\Traits\HasSeoFields;
use App\Traits\Versionable;
use App\Traits\Schedulable;
use Modules\AuditLog\Traits\Auditable;

class Video extends Model
{
    use HasFactory, SoftDeletes, HasSlug, HasSeoFields, Versionable, Schedulable, Auditable;

    protected $table = 'videos';
    
    protected $slugSource = 'title';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'video_url',
        'video_upload',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Scope a query to search videos
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%');
        });
    }

    /**
     * Get video source (URL or uploaded file)
     */
    public function getVideoSourceAttribute(): ?string
    {
        return $this->video_url ?? $this->video_upload;
    }
}
