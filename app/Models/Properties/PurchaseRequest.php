<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{
    use HasFactory;

    protected $table = 'purchase_requests';

    protected $fillable = [
        'requester_id',
        'item_id',
        'quantity',
        'unit_price',
        'total_cost',
        'approver_id',
        'status',
        'remark',
    ];
}
