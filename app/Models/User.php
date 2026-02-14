<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity; // Import the LogsActivity trait
use Spatie\Activitylog\LogOptions; // Import LogOptions

class User extends Authenticatable
{
    use Notifiable, HasRoles, LogsActivity; // Include LogsActivity in the traits

    protected $fillable = [
        'name', 'email', 'password','tenant_id','role','chat_id'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Implementing the getActivitylogOptions method
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable() // Automatically log fillable attributes
            ->setDescriptionForEvent(fn(string $eventName) => "User's account has been {$eventName}"); // Customize the log message
    }
}