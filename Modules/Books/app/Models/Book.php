<?php

namespace Modules\Books\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasSlug;
use App\Traits\HasSeoFields;
use Modules\AuditLog\Traits\Auditable;
use Modules\Authors\Models\Author;

class Book extends Model
{
    use HasFactory, SoftDeletes, HasSlug, HasSeoFields, Auditable;

    protected $table = 'books';
    
    protected $slugSource = 'title';

    protected $fillable = [
        'title',
        'class',
        'subject',
        'description',
        'author',
        'curriculum_alignment',
        'key_features',
        'price',
        'isbn',
        'publication_year',
        'language',
        'total_pages',
        'cover_image',
        'rating',
        'pdf_file',
        'author_id',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rating' => 'decimal:1',
        'publication_year' => 'integer',
        'total_pages' => 'integer',
        'cover_image' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public $timestamps = true;

    /**
     * Get the author that owns the book
     */
    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id');
    }

    /**
     * Scope a query to filter by class
     */
    public function scopeByClass($query, $class)
    {
        return $query->where('class', $class);
    }

    /**
     * Scope a query to filter by subject
     */
    public function scopeBySubject($query, $subject)
    {
        return $query->where('subject', $subject);
    }

    /**
     * Scope a query to search books
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhereHas('author', function($authorQuery) use ($search) {
                  $authorQuery->where('name', 'like', '%' . $search . '%');
              });
        });
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Get first cover image
     */
    public function getFirstCoverImageAttribute(): ?string
    {
        if (is_array($this->cover_image) && count($this->cover_image) > 0) {
            return $this->cover_image[0];
        }
        return null;
    }
}
