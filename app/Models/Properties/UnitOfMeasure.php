<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitOfMeasure extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'code',
        'description',

    ];
    public static $searchable = [
        'code',
        'description'

    ];
    public static $sortable = [
        'code',
        'description'

    ];

    protected static $logAttributes= [
        'code',
        'description',

    ];
}
