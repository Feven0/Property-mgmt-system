<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions; // Import LogOptions

class AccountingPeriodMonth extends Model
{
    use HasFactory;

    protected $table = 'accounting_period_month';
    public $timestamps = true;

    protected $fillable = [
        'accounting_period_id',
        'name',
        'workable_days',
        'month_start_date',
        'month_end_date',
        'is_current_month',
    ];

    protected static $logAttributes = [
        'accounting_period_id',
        'name',
        'month_start_date',
        'month_end_date',
        'is_current_month',
    ];

    
}