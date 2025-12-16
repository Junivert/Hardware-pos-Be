<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'contact_person',
        'phone_number',
        'email',
        'address',
        'notes',
        'status',
    ];

    public function orders()
    {
        return $this->hasMany(SupplierOrder::class);
    }
}


