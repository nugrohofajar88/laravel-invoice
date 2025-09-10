<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingPaymentInvoices extends Model
{
    protected $table = 'accounting_payment_invoices';
    public $timestamps = false;

    protected $fillable = [
        'id_payment',
        'id_invoice',
        'amount',
        'is_down_payment', // 1: true, 0: false
        'cancelled_on',
        'fully_refunded', // 1: true, 0: false
    ];
}
