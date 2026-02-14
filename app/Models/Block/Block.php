<?php

namespace App\Models\Block;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    protected $primaryKey = 'block_id';

    protected $fillable = [
        'building_id',
        'floor_id',
        'block_number',
        'size_in_kare',
        'type',
        'price_per_kare'
    
    ];

    public static $searchable = [
        'building_id',
        'floor_id',
        'block_number',
        'size_in_kare',
    
    ];
}
