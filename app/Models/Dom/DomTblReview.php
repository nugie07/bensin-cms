<?php

namespace App\Models\Dom;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DomTblReview extends Model
{
    use SoftDeletes;
    protected $table    = 'dom.dom_tbl_review';
    public $primaryKey  = 'review_id';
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

    public function order()
	{
        return $this->hasOne('App\Models\Dom\DomTblOrder', 'id', 'order_id')->with('user','product');
    }

}
