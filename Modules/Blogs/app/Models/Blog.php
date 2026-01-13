<?php

namespace Modules\Blogs\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasSlug;
use App\Traits\HasSeoFields;
use App\Traits\Versionable;
use App\Traits\Schedulable;
use Modules\AuditLog\Traits\Auditable;
use App\Models\User;
use Modules\Users\Models\User as ModelsUser;

class Blog extends Model
{
    use HasFactory, SoftDeletes, HasSlug, HasSeoFields, Versionable, Schedulable, Auditable;

    protected $table = 'blogs';
    
    protected $slugSource = 'blog_name';
    
    protected $fillable = [
        'blog_name',
        'description',
        'writer_name',
        'image',
        'tag',
        'published_date',
        'content',
        'author_id',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
        'file',
        'tags',
    ];

    protected $casts = [
        'published_date' => 'date',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the author that owns the blog
     */
    public function author()
    {
        return $this->belongsTo(ModelsUser::class, 'author_id');
    }

    /**
     * Scope a query to only include published blogs
     */
    public function scopePublished($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope a query to filter by tag
     */
    public function scopeByTag($query, $tag)
    {
        return $query->where('tag', $tag);
    }

    /**
     * Scope a query to search blogs
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('blog_name', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%')
              ->orWhere('writer_name', 'like', '%' . $search . '%');
        });
    }
}
