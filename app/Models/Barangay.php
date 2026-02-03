<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{
    protected $fillable = ([
        'barangay',
        'contactnumber',
        'emailaddress',
        'barangaycaptain',
        'contactnocaptain',
    ]);

    public function marijuanas() {
        return $this->hasMany(Marijuana::class, 'placeofincident');
    }
    
    public function methamphetamines() {
        return $this->hasMany(Methamphetamine::class, 'placeofincident');
    }

    public function gamblings() {
        return $this->hasMany(Gambling::class, 'placeofincident');
    }

    public function loggings() {
        return $this->hasMany(Logging::class, 'placeofincident');
    }

    public function firearms() {
        return $this->hasMany(Firearm::class, 'placeofincident');
    }

    public function fishings() {
        return $this->hasMany(Fishing::class, 'placeofincident');
    }

    public function thefts() {
        return $this->hasMany(Theft::class, 'placeofincident');
    }

    public function robberies() {
        return $this->hasMany(Robbery::class, 'placeofincident');
    }

    public function carnaps() {
        return $this->hasMany(Carnap::class, 'placeofincident');
    }

    public function motorcycles() {
        return $this->hasMany(Motorcycle::class, 'placeofincident');
    }

    public function rapes() {
        return $this->hasMany(Rape::class, 'placeofincident');
    }

    public function murders() {
        return $this->hasMany(Murder::class, 'placeofincident');
    }

    public function homicides() {
        return $this->hasMany(Homicide::class, 'placeofincident');
    }

    public function injuries() {
        return $this->hasMany(Injury::class, 'placeofincident');
    }

    public function wanted_people() {
        return $this->hasMany(WantedPerson::class, 'placeofincident');
    }

    public function most_wanted_people() {
        return $this->hasMany(MostWantedPerson::class, 'placeofincident');
    }
}
