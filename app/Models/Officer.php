<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $fillable = ([
        'firstname',
        'lastname',
        'middlename',
        'suffix',
        'gender',
        'dateofbirth',
        'contactnumber',
        'emailaddress',
        'status',

        'idnumber',
        'rank',

        'image',
        'emergencycontactperson',
        'emergencycontactnumber',
    ]);

    public function marijuanas() {
        return $this->hasMany(Marijuana::class, 'policeofficer');
    }
    
    public function methamphetamines() {
        return $this->hasMany(Methamphetamine::class, 'policeofficer');
    }

    public function gamblings() {
        return $this->hasMany(Gambling::class, 'policeofficer');
    }

    public function loggings() {
        return $this->hasMany(Logging::class, 'policeofficer');
    }

    public function firearms() {
        return $this->hasMany(Firearm::class, 'policeofficer');
    }

    public function fishings() {
        return $this->hasMany(Fishing::class, 'policeofficer');
    }

    public function thefts() {
        return $this->hasMany(Theft::class, 'policeofficer');
    }

    public function robberies() {
        return $this->hasMany(Robbery::class, 'policeofficer');
    }

    public function carnaps() {
        return $this->hasMany(Carnap::class, 'policeofficer');
    }

    public function motorcycles() {
        return $this->hasMany(Motorcycle::class, 'policeofficer');
    }

    public function rapes() {
        return $this->hasMany(Rape::class, 'policeofficer');
    }

    public function murders() {
        return $this->hasMany(Murder::class, 'policeofficer');
    }

    public function homicides() {
        return $this->hasMany(Homicide::class, 'policeofficer');
    }

    public function injuries() {
        return $this->hasMany(Injury::class, 'policeofficer');
    }

    public function wanted_people() {
        return $this->hasMany(WantedPerson::class, 'policeofficer');
    }

    public function most_wanted_people() {
        return $this->hasMany(MostWantedPerson::class, 'policeofficer');
    }
}
