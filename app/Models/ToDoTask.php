<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToDoTask extends Model
{
    // explicitly specify the table name
    protected $table = 'ToDoTask';

    protected $fillable = [
        'title',
        'description',
        'startdate',
        'enddate',
        'fileupload'
    ];

    protected $casts = [
        'startdate' => 'date',
        'enddate' => 'date',
    ];
}
