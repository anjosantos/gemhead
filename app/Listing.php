<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Category;
use Laravel\Scout\Searchable;

class Listing extends Model
{
    //use Searchable;
    public function category(){
        return $this->belongsTo('App\Category');
    }
    public function location(){
        return $this->belongsTo('App\Location');
    }

    public function user(){
        return $this->belongsTo('App\User');
    }

    public function attributelistings(){
        return $this->hasMany('App\AttributeListing');
    }
}
