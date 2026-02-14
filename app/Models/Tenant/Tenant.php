<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'full_name_amharic',
        'email',
        'phone_number',
        'phone_number_2',
        'address',
        'id_passport_no',
        'gender',
        'tin_number',
        'primary_account_number',
    ]; 
}
