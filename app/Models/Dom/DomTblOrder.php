<?php

namespace App\Models\Dom;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DomTblOrder extends Model
{
    use SoftDeletes;
    protected $table    = 'dom.dom_tbl_order';
    public $timestamps  = true;
    protected $guarded  = [];

    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';

    public function user()
	{
        return $this->hasOne('App\Models\Uma\UmaTblUser', 'user_id', 'user_id');
    }

    public function product()
	{
        return $this->hasOne('App\Models\Gco\GcoTblFuelType', 'id', 'product_id');
    }

    public function driver()
	{
        return $this->hasOne('App\Models\Dma\DmaTblDriver', 'driver_id', 'driver_id')->with('user');
    }
}
