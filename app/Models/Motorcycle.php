<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motorcycle extends Model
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

        'suspectfirstname',
        'suspectlastname',
        'suspectmiddlename',
        'suspectage',
        'suspectgender',
        'suspectmaritalstatus',
        'suspectprovince',
        'suspectmunicipalitycity',
        'suspectbarangay',

        'brandmodel',
        'color',
        'plateno',
        'itemrecovered',
        'facts',
        'casestatus',
        'placeofincident',
        'dateofapprehension',

        'policeofficer',

        'crimecategory',
        'casetype',
    ]);
}
