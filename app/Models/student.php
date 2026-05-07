<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [

        'name',
        'email',
        'phone',
        's_class',
        'department',
        'institute',
        'address',
        'gender',
        'parents',
        'parents_phone',
        'blood_group',
        'photo',
        'date_of_birth',

    ];

}
