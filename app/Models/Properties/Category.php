<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Category extends Model
{
    use HasFactory;

    protected $table = 'item_categories';
    public $timestamps = true;


    protected $fillable = [
        'code',
        'description'
    ];
    public static $searchable = [
        'code',
        'description'

    ];
    public static $sortable = [
        'code',
        'description'

    ];
    public static $logAttributes = [
        'code',
        'description'

    ];
}
