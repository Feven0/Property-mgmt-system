<?php

namespace App\Models\Rental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalAttachements extends Model
{
    use HasFactory;
    protected $table = 'rental_attachments'; 

    protected $fillable = [
        'tenant_id',
        'attachment_type',
        'file_path',
        'remark',
        'invoice_id'
    ];
    

}
