<?php

namespace Modules\Locations\Models;

use Illuminate\Database\Eloquent\Model;

class Muncipality extends Model
{
    protected $table = "municipalities";
    
    public function category(){
        return $this->belongsTo(RegionCategory::class,'category_id','id');
    }

    public function districts(){
        return $this->belongsTo(District::class,'district_id','id');
    }
}
