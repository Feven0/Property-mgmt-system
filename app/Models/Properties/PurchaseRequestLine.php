<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequestLine extends Model
{
    use HasFactory;

    protected $fillable=[
        'item_id',
        'quantity',
        'purchase_id'
    ];
}
