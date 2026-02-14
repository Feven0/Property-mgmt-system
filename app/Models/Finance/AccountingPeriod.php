<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions; // Correctly import LogOptions

class AccountingPeriod extends Model
{
    use HasFactory;

    protected $table = 'accounting_period';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'year_start_date',
        'year_end_date',
        'year',
        'is_current_year',
        'is_closed',
    ];

    public static $searchable = [
        'name',
        'year_start_date',
        'year_end_date',
        'year',
        'is_current_year',
        'is_closed',
    ];

    protected static $logAttributes = [
        'name',
        'year_start_date',
        'year_end_date',
        'year',
        'is_current_year',
        'is_closed',
    ];

}