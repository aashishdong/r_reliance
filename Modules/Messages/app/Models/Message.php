<?php

namespace Modules\Messages\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['full_name', 'email', 'phone', 'subject_id', 'message', 'is_read'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
