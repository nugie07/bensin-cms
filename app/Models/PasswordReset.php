<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    protected $table = 'cms.password_resets';
    public $timestamps = true;

    protected $fillable = [
        'email', 'token'
    ];

    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
}
