<?php

namespace App\Models\HR; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttachments extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'file_path',
        'attachement_type',
        'remark',  
    ];
} 
