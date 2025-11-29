<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
    protected $fillable =[
        'title',
        'description',
        'due date',
        'priority',
        'completed',
    ];
}
