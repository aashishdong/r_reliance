<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'versionable_type',
        'versionable_id',
        'user_id',
        'version_number',
        'content',
        'change_summary',
    ];

    protected $casts = [
        'content' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the owning versionable model.
     */
    public function versionable()
    {
        return $this->morphTo();
    }

    /**
     * Get the user who created this version.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
