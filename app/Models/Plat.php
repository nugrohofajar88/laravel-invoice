<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
    protected $table = 'plat_prices';
    public $timestamps = false;

    protected $fillable = [
        'id_office',
        'id_plat',
        'size',
        'price',
        'discount',
        'qty',
        'deleted',
        'created_on',
        'created_by',
        'deleted_on',
        'deleted_by',
        'updated_on',
        'updated_by',
    ];


    public function scopeNotDeleted($query)
    {
        return $query->where('deleted', 0);
    }

    public function scopeOnlyDeleted($query)
    {
        return $query->where('deleted', 1);
    }

    public function softDelete()
    {
        $this->deleted = 1;
        $this->save();
    }

    public function restore()
    {
        $this->deleted = 0;
        $this->save();
    }

    public function office()
    {
        return $this->belongsTo(Offices::class, 'id_office');
    }

    public function plat_type()
    {
        return $this->belongsTo(PlatTypes::class, 'id_plat');
    }
}
