<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class StoreLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'is_active'
    ];
    public static $searchable = [
        'code',
        'description',

    ];
    public static $sortable = [
        'code',
        'description',
    ];

    public static $logAttributes= [
        'code',
        'description',
    ];
}
