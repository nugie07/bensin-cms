<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;

class Users extends Model
{
    
    // protected $table = 'users';
    // protected $guarded = [];
    // protected $hidden = [
    //     'password'
    // ];
    // const CREATED_AT = 'create_time';
    // const UPDATED_AT = 'update_time';

    protected $table = 'uma.uma_tbl_user';
    protected $guarded = [];
    protected $hidden = [
        'password'
    ];
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';

}
