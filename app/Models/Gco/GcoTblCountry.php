<?php

namespace App\Models\Gco;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\SoftDeletes;

class GcoTblCountry extends Model
{
    
    use SoftDeletes;
    protected $table = 'gco.gco_tbl_country';
    protected $guarded = [];
    public $primaryKey = 'country_id';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';

}
