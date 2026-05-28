<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $table = 'student_table';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'email', 'age'];
}
