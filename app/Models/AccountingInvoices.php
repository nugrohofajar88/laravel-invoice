<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingInvoices extends Model
{
    protected $table = 'accounting_invoices';
    public $timestamps = false;

    protected $fillable = [
        'id_transaction',
        'invoice_number',
        'amount',
        'discount',
        'discount_amount', // discount on total invoice 
        'processed_time',
        'done_time',
        'status', // 0: confirmation, 1: request token, 2: waiting list, 3: processing, 4: done, 5 : Cancelled
    ];

}
