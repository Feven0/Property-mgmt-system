<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class PurchaseReceiveLine extends Model
{
    use HasFactory;

    protected $table = 'purchase_receive_lines';
    public $timestamps = true;

    protected $fillable = [
        'purchase_receive_id',
        'quantity',
        'item_id',
        'unit_of_measure_id',
        'unit_price',
        'location_id',
    ];
    
    protected static $logAttributes  = [
        'purchase_receive_id',
        'quantity',
        'item_id',
        'unit_of_measure_id',
        'location_id',
    ];
}
