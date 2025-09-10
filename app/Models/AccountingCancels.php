<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingCancels extends Model
{
    protected $table = 'accounting_cancels';
    public $timestamps = false;

    protected $fillable = [
        'id_transaction',
        'id_invoice',
    ];
}
