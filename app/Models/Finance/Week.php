<?php

namespace App\Models\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Week extends Model
{

    use HasFactory;

    protected $table = 'weeks';
    public $timestamps = true;


    protected $fillable = [
        'name',
        'accounting_period_id',
        'workable_days',
        'start_date',
        'end_date',
        'remark'
    ];
    public static $searchable = [
        'name',
        'accounting_period_id',
        'workable_days',
        'start_date',
        'end_date',
        'remark'

    ];
    protected static $logAttributes = [
        'name',
        'accounting_period_id',
        'workable_days',
        'start_date',
        'end_date',
        'remark'
    ];}
