<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatSizes extends Model
{
    protected $table = 'plat_sizes';
    public $timestamps = false;

    protected $fillable = [
        'size',
    ];
}
