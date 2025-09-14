<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actor extends Model
{
    protected $fillable = [
        'email',
        'description',
        'description_sha256',
        'first_name',
        'last_name',
        'address',
        'gender',
        'height',
        'weight',
        'age',
    ];
}
