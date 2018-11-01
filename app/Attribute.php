<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\AttributeValue;

class Attribute extends Model
{
    public function values(){
        return $this->hasMany('App\AttributeValue');
    }
    public function attributelistings(){
        return $this->hasMany('App\AttributeListing');
    }
}
