<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $table = 'transactions';
    public $timestamps = false;

    protected $fillable = [
        'id_office',
        'id_customer',
        'transaction_type', // 1:purchasing, 2:payment
        'transacted_on',
        'handle_by_id',
        'cancelled_on',
        'posted',
        'notes',
    ];
}
