<?php

namespace App\Models\Building;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity; // Import LogsActivity
use Spatie\Activitylog\LogOptions; // Import LogOptions

class Building extends Model
{
    use HasFactory, LogsActivity; // Add LogsActivity trait

    public $timestamps = true;

    protected $fillable = [
        'name',
        'address',
        'total_floors',
    ];

    public static $searchable = [
        'name',
        'address',
        'total_floors',
    ];

    // Implementing the getActivitylogOptions method
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable() // Automatically log fillable attributes
            ->setDescriptionForEvent(fn(string $eventName) => "Building '{$this->name}' has been {$eventName}.");
    }
}