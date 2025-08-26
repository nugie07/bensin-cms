<?php

namespace App\Models\Gco;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\SoftDeletes;

class GcoTblPaymentMethodCategory extends Model
{
    
    use SoftDeletes;
    protected $table = 'gco.gco_tbl_payment_method_category';
    protected $guarded = [];
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';
}
