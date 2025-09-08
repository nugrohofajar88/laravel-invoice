<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machines extends Model
{
    protected $table = 'office_machines';
    public $timestamps = false;

    protected $fillable = [
        'id_office',
        'id_cutting_type',
        'no_machine',
        'is_used',
        'deleted'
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

    public function cuttingType()
    {
        return $this->belongsTo(CuttingTypes::class, 'id_cutting_type');
    }
}
