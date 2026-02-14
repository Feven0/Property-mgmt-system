<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class PurchaseReceiveHeader extends Model
{
    use HasFactory;

    protected $table = 'purchase_receive_headers';
    public $timestamps = true;

    protected $fillable = [
        'order_id',
        'grn_unmber',
        'received_date',
        'total_quantity',
        'reference_no',
        'shipping_cost',
        'grand_total',
        'plate_no',
        'user_id',
        'external_document_no',
    ];
    public static $searchable = [
        'order_id',
        'grn_unmber',
        'received_date',
        'total_quantity',
        'reference_no',
        'shipping_cost',
        'grand_total',
        'plate_no',
        'user_id',
        'external_document_no',
    ];
    protected static $logAttributes = [
        'order_id',
        'grn_unmber',
        'received_date',
        'total_quantity',
        'reference_no',
        'shipping_cost',
        'grand_total',
        'plate_no',
        'user_id',
        'external_document_no',
    ];
}
