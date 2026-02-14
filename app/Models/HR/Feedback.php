<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;


class Feedback extends Model
{
    use HasFactory;
  //  use LogsActivity;
    protected $fillable = ['type','comment','status'];


    protected static $logAttributes = ['type','comment','status'];
}
