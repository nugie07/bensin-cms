<?php

namespace App\Models\Gco;

use App\Models\Gco\GcoTblPaymentMethodCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\SoftDeletes;

class GcoTblPaymentMethod extends Model
{
    
    use SoftDeletes;
    protected $table = 'gco.gco_tbl_payment_method';
    protected $guarded = [];
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';

    public function payment_method_category() 
    {
        return $this->belongsTo(GcoTblPaymentMethodCategory::class, "category_id");
    }
}
