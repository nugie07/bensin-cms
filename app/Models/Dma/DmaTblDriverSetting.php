<?php

namespace App\Models\Dma;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DmaTblDriverSetting extends Model
{
    use SoftDeletes;
    protected $table = 'dma.dma_tbl_driver_setting';
    protected $guarded = [];
    public $timestamps = true;

    public $primaryKey = 'id';

    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';
    
    public function product()
	{
        return $this->hasOne('App\Models\Gco\GcoTblFuelType', 'id', 'product_id');
    }

}
