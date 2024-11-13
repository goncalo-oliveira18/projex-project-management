<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'city';

    public function country(){
        return $this->belongsTo(Country::country, 'country');
    }
    public function account(){
        return $this->hasOne(City::city, 'city');
    }
}
