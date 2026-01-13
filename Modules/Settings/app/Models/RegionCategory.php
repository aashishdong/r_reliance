<?php

namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class RegionCategory extends Model
{
    protected $fillable = [
        'name',
        'short_code',
        'description',
    ];
}
