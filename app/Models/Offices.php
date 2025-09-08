<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Offices extends Model
{
    protected $table = 'offices';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'address',
        'city',
        'phone',
        'website',
        'email',
        'active',
        'deleted',
        'created_on',
        'created_by',
        'deleted_on',
        'deleted_by'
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

    public function user()
    {
        return $this->hasMany(User::class, 'id_office');
    }

    public function sales()
    {
        return $this->hasMany(Sales::class, 'id_office');
    }

    public function machines()
    {
        return $this->hasMany(Machines::class, 'id_office');
    }

    public function plat()
    {
        return $this->hasMany(Plat::class, 'id_office');
    }
}
