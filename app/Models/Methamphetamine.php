<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Methamphetamine extends Model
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

        'drugtype',
        'operationconducted',
        'drugquantity',
        'drugprice',
        'natureofinvolvement',
        'itemrecovered',
        'casestatus',
        'placeofincident',
        'dateofapprehension',

        'policeofficer',
        'crimecategory',
    ]);
}
