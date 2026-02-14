<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;


class PurchaseHeader extends Model
{
    use HasFactory;

    protected $table = 'purchase_headers';
    public $timestamps = true;

    protected $fillable = [
        'po_number',
        'order_date',
        'supplier_id',
        'total_quantity',
        'reference_no',
        'total_cost',
        'grand_total',
        'is_withhold',
        'remark',
        'user_id',
        'status',
        'external_document_no',
    ];
    public static $searchable = [
        'po_number',
        'order_date',
        'remark',
        'external_document_no',
    ];
    protected static $logAttributes = [
        'po_number',
        'order_date',
        'supplier_id',
        'total_quantity',
        'reference_no',
        'total_cost',
        'shipping_cost',
        'grand_total',
        'is_withhold',
        'payment_type',
        'expected_payment_date',
        'remark',
        'user_id',
        'status',
        'external_document_no',
    ];
}
