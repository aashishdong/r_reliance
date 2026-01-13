<?php

namespace Modules\Homepage\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactStat extends Model
{
    protected $table = 'impact_stats';

    protected $fillable = [
        'title',
        'value',
        'unit',
        'icon',
        'description',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];
}
