<?php

namespace Modules\Locations\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    public function province()
    {
        return $this->belongsTo(Province::class); // assuming 'province_id' is the foreign key in the 'districts' table
    }
}
