<?php

namespace Modules\Distributors\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Locations\Models\Province;
use Modules\Locations\Models\District;
use Modules\Locations\Models\Muncipality;

class Distributor extends Model
{

    protected $fillable = [
        'name',
        'contact_number',
        'email_address',
        'google_maps_address',
        'website',
        'province_id',
        'district_id',
        'muncipality_id',
        'city',
        'remarks',
    ];
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function municipality()
    {
        return $this->belongsTo(Muncipality::class, 'muncipality_id');
    }
}
