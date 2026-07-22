<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $table = 'class_rooms';

    protected $primaryKey = 'id';

    public $timestamps = true; 

    protected $fillable = [
        'name',
        'grade',
        'section',
        'teacher',
        'schedule',
        'status'
    ];
}
