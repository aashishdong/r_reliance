<?php

namespace Modules\Homepage\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'main_header',
        'sub_header',
        'status',
    ];
}
