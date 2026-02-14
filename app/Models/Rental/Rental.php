<?php

namespace App\Models\Rental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;
    protected $primaryKey = 'rental_id';
    protected $fillable = [
        'tenant_id',
        'building_id',
        'block_id',
        'floor_id',
        'contract_start_date',
        'contract_end_date',
        'first_payment',
        'file'
    ];

    protected $searchable = [

        'tenant_id',
        'building_id',

    ];

  
}

