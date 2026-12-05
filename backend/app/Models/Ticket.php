<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Ticket extends Model
{
    /**
     * The connection name for the model.
     */
    protected $connection = 'mongodb';

    /**
     * The collection associated with the model.
     */
    protected $collection = 'tickets';

    /**
     * The attributes that can be mass assigned.
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'user_id',
        'assigned_to',
    ];

    /**
     * The attributes that should have default values.
     */
    protected $attributes = [
        'status' => 'open',
        'priority' => 'medium',
    ];
}
