<?php

namespace App\Models\Maintenance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequests extends Model
{
    use HasFactory;

    protected $table = 'maintenance_requests';

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'tenant_id',
        'building_id',
        'floor_id',
        'block_id',
        'maintenance_request_types',
        'maintainer_id',
        'description',
        'status',
        'request_date',
        'completion_date',
    ];
}
