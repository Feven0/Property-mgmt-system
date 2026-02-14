<?php

namespace App\Models\Properties;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreIssueHeader extends Model
{
    use HasFactory;

    protected $fillable=['siv_number','requester_id','issue_date','maintainance_id'];
}
