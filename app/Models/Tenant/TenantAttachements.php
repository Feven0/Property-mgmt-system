<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantAttachements extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'file_path',
        'attachement_type',
        'remark',  
    ];

}
