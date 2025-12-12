<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // Add the fields that can be mass-assigned
    protected $fillable = [
        'title',
        'code',
        'instructor',
        'credits',
        'description',
    ];
}