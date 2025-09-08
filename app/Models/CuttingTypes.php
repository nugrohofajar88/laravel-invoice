<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingTypes extends Model
{
    protected $table = 'cutting_types';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'deleted',
    ];

    public function scopeNotDeleted($query)
    {
        return $query->where('deleted', 0);
    }

    public function machines()
    {
        return $this->hasMany(Machines::class, 'id_cutting_type');
    }

    public function jasa()
    {
        return $this->hasMany(Jasa::class, 'id_cutting_type');
    }

    public function softDelete()
    {
        $this->deleted = 1;
        $this->save();
    }
}
