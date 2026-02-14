<?php

namespace App\Models\Building;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingSettings extends Model
{
    use HasFactory;

    protected $table = 'building_settings';

    protected $fillable = [
        'start_date',
        'end_date',
        'building_id',
        'floor_id',
        'block_id',
        'floor_number',
        'price_per_square_kare',
    ];

}
