<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'month_id',
        'type',
        'total_amount',
        'paid_amount',
        'status',
        'document_no',
        'remaining_amount'
        
    ];
    public static $searchable = [
        'tenant_id',
        'month_id',
        'type',
        'total_amoutn',
    ];

}
