<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    protected $fillable = [
        'description',
        'uom_id',
        'item_category_code',
        'product_group_code',
        'model',
        'part_no',
    ];
    public static $searchable = [
       'items.description'
    ];

    protected static $logAttributes = [
      
        'description',
        'uom_id',
        'item_category_code',
        'product_group_code',
        'standard_amount',
        'model',
        'part_no',
    ];
}
