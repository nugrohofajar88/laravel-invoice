<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeBankAccounts extends Model
{
    protected $table = 'office_accounts';

    public $timestamps = false;

    protected $fillable = [
        'id_office',
        'name',
        'number_account',
        'owner_name',
        'default',
    ];
}
