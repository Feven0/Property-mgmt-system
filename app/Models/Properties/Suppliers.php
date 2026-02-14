<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suppliers extends Model
{
    use HasFactory;
    protected $fillable = [
        'tin_number',
        'supplier_name',
        'address',
        'email',
        'balance',
    ];
    public static $searchable = [
        'tin_number',
        'supplier_name',
        'address',
        'email',
        'balance',

    ];
    public static $sortable = [
        'tin_number',
        'supplier_name',
        'address',
        'email',
        'balance',

    ];

    protected static $logAttributes  = [
        'tin_number',
        'supplier_name',
        'address',
        'email',
        'balance',
    ];
}
