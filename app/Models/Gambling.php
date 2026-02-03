<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gambling extends Model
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
        'itemrecovered',
        'facts',
        'casestatus',
        'placeofincident',
        'dateofapprehension',

        'policeofficer',

        'crimecategory',
        'casetype'
    ]);
}
