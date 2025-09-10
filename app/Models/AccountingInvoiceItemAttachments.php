<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingInvoiceItemAttachments extends Model
{
    protected $table = 'accounting_invoice_item_attachments';
    public $timestamps = false;

    protected $fillable = [
        'id_invoice_item',
        'original_name',
        'encrypted_name',
        'ext',
        'size',
        'location',
        'deleted',
        'created_on',
        'deleted_on',
    ];
}
