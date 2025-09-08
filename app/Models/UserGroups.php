<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserGroups extends Model
{
    protected $table = 'users_groups';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'group_id',
    ];
}
