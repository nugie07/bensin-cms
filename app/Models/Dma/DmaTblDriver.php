<?php

namespace App\Models\Dma;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DmaTblDriver extends Model
{
    use SoftDeletes;
    protected $table = 'dma.dma_tbl_driver';
    protected $guarded = [];
    public $timestamps = true;

    public $primaryKey = 'driver_id';

    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';
    
    public function user()
	{
        return $this->hasOne('App\Models\Uma\UmaTblUser', 'user_id', 'user_id')->with('country');
    }

    public function product_driver()
	{
        return $this->hasOne('App\Models\Dma\DmaTblDriverSetting', 'driver_id', 'driver_id')->with('product');
    }

    

}
