<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeSettings extends Model
{
    protected $table = 'office_settings';

    public $timestamps = false;

    protected $fillable = [
        'id_office',
        'code',
        'value',
    ];
}
