<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class AccountingPeriodQuarter extends Model
{
    use HasFactory;
    protected $table = 'accounting_period_quarter';
    public $timestamps = true;

    protected $fillable = [
        'accounting_period_id',
        'name',
        'workable_days',
        'quarter_start_date',
        'quarter_end_date',
        'is_current_quarter',
    ];

    protected static $logAttributes = [
        'accounting_period_id',
        'name',
        'workable_days',
        'quarter_start_date',
        'quarter_end_date',
        'is_current_quarter',
    ];
}
