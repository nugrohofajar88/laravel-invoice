<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingPayments extends Model
{
    protected $table = 'accounting_payments';
    public $timestamps = false;

    protected $fillable = [
        'id_transaction',
        'payment_method_id',
    ];
}
