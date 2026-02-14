<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class ProductGroup extends Model
{
    use HasFactory;

    protected $table = 'product_groups';
    public $timestamps = true;


    protected $fillable = [
        'code',
        'category_id',
        'description',
        'is_active'
    ];

    public static $searchable = [
        // 'code',
        'category_id',
        // 'description'
    ];
    protected static $logAttributes = [
        'code',
        'category_id',
        'description'
    ];
}
