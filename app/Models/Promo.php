<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promo extends Model
{
    use SoftDeletes;
    
    protected $table = 'cms.cms_tbl_promo';
    protected $guarded = [];

    const DELETED_AT = 'delete_time';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    

}
