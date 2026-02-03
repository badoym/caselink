<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Firearm extends Model
{
    protected $fillable = ([
        'firstname',
        'lastname',
        'middlename',
        'age',
        'gender',
        'maritalstatus',
        'province',
        'municipalitycity',
        'barangay',

        'operationconducted',
        'firearmsrecovered',
        'firearmssurrendered',
        'facts',
        'casestatus',
        'placeofincident',
        'dateofapprehension',
        
        'policeofficer',

        'crimecategory',
        'casetype'
    ]);
}
