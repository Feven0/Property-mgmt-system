<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class ItemLedgerEntry extends Model
{
    use HasFactory;
    protected $table = 'item_ledger_entry';
    public $timestamps = true;

    protected $fillable = [
        'item_id',
        'posting_date',
        'document_no',
        'entry_type',
        'document_type',
        'quantity',
        'unit_cost',
        'unit_price',
        'amount_including_vat',
        'location',
        'external_document_number',
        'user_id',
        'document_id'
    ];  
    public static $searchable = [
        'item_id',
        'posting_date',
        'document_no',
        'entry_type',
        'document_type',
        'quantity',
        'unit_cost',
        'unit_price',
        'amount_including_vat',
        'location',
        'external_document_number',
        'document_id'
    ];

    protected static $logAttributes = [
        'item_id',
        'posting_date',
        'document_no',
        'entry_type',
        'document_type',
        'quantity',
        'unit_cost',
        'unit_price',
        'amount_including_vat',
        'location',
        'external_document_number',
        'user_id',
        'document_id'
    ];
}
