<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class PurchaseLine extends Model
{
    use HasFactory;

    protected $table = 'purchase_lines';
    public $timestamps = true;

    protected $fillable = [
        'purchase_type',
        'quantity',
        'quantity_to_receive',
        'quantity_received',
        'vat_percentage',
        'purchase_id',
        'item_id',
        'unit_of_measure_id',
        'location_id',
        'discount',
        'unit_cost',
        'amount_including_vat',
    ];
    public static $searchable = [
        'purchase_type',
        'quantity',
        'quantity_to_receive',
        'quantity_received',
        'prepayment',
        'vat_percentage',
        'purchase_id',
        'item_id',
        'unit_of_measure_id',
        'location_id',
        'discount',
        'unit_cost',
        'amount_including_vat',
    ];
    protected static $logAttributes = [
        'purchase_type',
        'quantity',
        'quantity_to_receive',
        'quantity_received',
        'prepayment',
        'vat_percentage',
        'purchase_id',
        'item_id',
        'unit_of_measure_id',
        'location_id',
        'discount',
        'unit_cost',
        'amount_including_vat',
    ];


}
