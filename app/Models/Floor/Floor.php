<?php

namespace App\Models\Floor;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    use HasFactory;

    protected $primaryKey = 'floor_id';

  


    protected $fillable = [
        'building_id',
        'floor_number',
        'total_blocks',
        'size_in_kare',
    ];

    public static $searchable = [
        'floor_number',
        'size_in_kare',
        'total_blocks',
    ];
}
