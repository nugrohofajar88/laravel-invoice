<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingInvoiceItems extends Model
{
    protected $table = 'accounting_invoice_items';
    public $timestamps = false;

    protected $fillable = [
        'id_invoice',
        'id_plat',
        'id_service',
        'price', // item price
        'qty', // service_price qty using decimal
        'minutes', // for price using minutes
        'amount', // subtotal item
        'discount', // discount per item
        'discount_amount', // discount on total item
        'notes',
        'fully_refunded',
        'cancelled_on',
        'status', // 0: confirmation, 1: request token, 2: waiting list, 3: processing, 4: done, 5 : Cancelled
    ];
}
