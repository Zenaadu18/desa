<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hukum extends Model
{
    protected $fillable = [
        'title', 
        'number', 
        'year', 
        'type', 
        'description', 
        'file_path'
    ];
}
