<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatTypes extends Model
{
    protected $table = 'plat_types';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'deleted',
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

    public function plat()
    {
        return $this->hasMany(Plat::class, 'id_plat');
    }
}
