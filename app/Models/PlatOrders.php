<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatOrders extends Model
{
    protected $table = 'office_plat_order';
    public $timestamps = false;

    protected $fillable = [
        'id_office',
        'transacted_on',
        'id_plat',
        'size',
        'price_purchase',
        'price_sale',
        'qty',
        'handle_by_id',
    ];

    public function office()
    {
        return $this->belongsTo(Offices::class, 'id_office');
    }

    public function plat_type()
    {
        return $this->belongsTo(PlatTypes::class, 'id_plat');
    }
}
