<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Jasa extends Model
{
    protected $table = 'service_prices';
    public $timestamps = false;

    protected $fillable = [
        'id_plat',
        'id_cutting_type',
        'size',
        'easy',
        'medium',
        'difficult',
        'per_minute',
        'discount',
        'delete',
        'created_on',
        'created_by',
        'deleted_on',
        'deleted_by',
    ];

    // Custom scope untuk yang belum didelete
    public function scopeNotDeleted($query)
    {
        return $query->where('deleted', 0);
    }

    // Custom scope untuk yang sudah didelete
    public function scopeOnlyDeleted($query)
    {
        return $query->where('deleted', 1);
    }

    // Soft delete manual
    public function softDelete()
    {
        $this->deleted = 1;
        $this->deleted_on = get_current_datetime();
        $this->deleted_by = Auth::user()->id;
        $this->save();
    }

    // Restore manual
    public function restore()
    {
        $this->deleted = 0;
        $this->save();
    }

    public function cutting()
    {
        return $this->belongsTo(CuttingTypes::class, 'id_cutting_type');
    }

    public function plat_type()
    {
        return $this->belongsTo(PlatTypes::class, 'id_plat');
    }
}
