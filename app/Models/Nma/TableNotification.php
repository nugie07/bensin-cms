<?php

namespace App\Models\Nma;

use Illuminate\Database\Eloquent\Model;

class TableNotification extends Model
{
    protected $table = 'nma.nma_tbl_notification';
    public $timestamps = false  ;

    protected $guarded = [];

    const CREATED_AT = 'create_time';
}
