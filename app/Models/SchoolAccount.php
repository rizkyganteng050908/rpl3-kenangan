<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolAccount extends Model
{
    protected $fillable = ['label', 'username', 'password'];
}