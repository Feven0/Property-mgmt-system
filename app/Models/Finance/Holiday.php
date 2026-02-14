<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Holiday extends Model
{
    use HasFactory;
    protected $table = 'holidays';
    public $timestamps = true;


    protected $fillable = [
        'month_id',
        'closing_purpose',
        'date',
        'remark',
    ];
    public static $searchable = [
        'month_id',
        'closing_purpose',
        'date',
        'remark',

    ];
    protected static $logAttributes = [
        'month_id',
        'closing_purpose',
        'date',
        'remark',
    ];
}
