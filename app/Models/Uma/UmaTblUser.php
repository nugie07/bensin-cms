<?php

namespace App\Models\Uma;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\SoftDeletes;

class UmaTblUser extends Model
{
    use SoftDeletes;
    protected $table = 'uma.uma_tbl_user';
    protected $guarded = [];
    protected $hidden = [
        'password'
    ];
    public $primaryKey = 'user_id';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    const DELETED_AT = 'delete_time';



    public function country()
	{
        return $this->hasOne('App\Models\Gco\GcoTblCountry', 'country_id', 'country_id');
    }
}
