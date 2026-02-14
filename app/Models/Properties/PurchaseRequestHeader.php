<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequestHeader extends Model
{
    use HasFactory;
    protected $fillable = [
        'requester_id',
        'request_date',
        'approver_id',
        'status',
        'remark',
    ];
}
