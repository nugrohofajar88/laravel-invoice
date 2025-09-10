<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingPaymentAttachments extends Model
{
    protected $table = 'accounting_payment_attachments';
    public $timestamps = false;

    protected $fillable = [
        'id_payment',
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
