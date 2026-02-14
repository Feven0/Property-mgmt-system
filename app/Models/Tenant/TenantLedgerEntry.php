<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantLedgerEntry extends Model
{
    use HasFactory;

    protected $table='tenant_ledger_entry';
    protected $fillable = ['invoice_id', 'amount', 'description','tenant_id','path','document_no','payment_date','document_type','approver_id'];


}
