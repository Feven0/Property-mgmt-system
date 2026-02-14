<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreIssueLine extends Model
{
    use HasFactory;

    protected $fillable=['item_id','store_issue_id','quantity','location'];
}
