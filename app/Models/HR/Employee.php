<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory; 

    protected $fillable = [
        'f_name',
        'l_name',
        'position_id',
        'phone',
        'email',
        'status',
        'birth_date',
        'years_of_experience',
        'employment_date',
        'martial_status',
        'is_male',
        'employeement_type',
        'amharic_f_name',
        'amharic_l_name',
    ];
}
