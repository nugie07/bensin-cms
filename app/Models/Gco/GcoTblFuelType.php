<?php

namespace App\Models\Gco;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\SoftDeletes;

class GcoTblFuelType extends Model
{
    
    use SoftDeletes;
    protected $table = 'gco.gco_tbl_fuel_type';
    protected $guarded = [];
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';

    public function brandOrSeller()
	{
        return $this->hasOne('App\Models\Gco\GcoTblSellerFuel', 'id', 'seller_id');
    }
}
