<?php

namespace Modules\Authors\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasSlug;
use App\Traits\HasSeoFields;
use Modules\AuditLog\Traits\Auditable;
use Modules\Books\Models\Book;

class Author extends Model
{
    use HasFactory, SoftDeletes, HasSlug, HasSeoFields, Auditable;

    protected $table = 'authors';
    
    protected $slugSource = 'name';

    protected $fillable = [
        'name',
        'tag',
        'contact',
        'email',
        'photo',
        'linkedin_profile',
        'website',
        'books_published',
        'achievements_recognition',
        'published_works',
        'bio',
        'slug',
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
     * Get the books for the author
     */
    public function books()
    {
        return $this->hasMany(Book::class, 'author_id');
    }

    /**
     * Scope a query to search authors
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('email', 'like', '%' . $search . '%')
              ->orWhere('bio', 'like', '%' . $search . '%');
        });
    }
}
