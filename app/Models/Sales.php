<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $table = 'sales';
    public $timestamps = false;

    protected $fillable = [
        'nik',
        'name',
        'address',
        'phone',
        'email',
        'id_office',
        'deleted',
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

    public function office()
    {
        return $this->belongsTo(Offices::class, 'id_office');
    }

    public function customer()
    {
        return $this->hasMany(Customer::class, 'id_sales');
    }
}
