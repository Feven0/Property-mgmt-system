<?php

namespace App\Models\Utilities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilities extends Model
{
    use HasFactory;

    protected $fillable = [
        'utility_type',
        'amount',
        'building_id',
        'month_id',
        'year_id',
        'remark',
    ];
}
