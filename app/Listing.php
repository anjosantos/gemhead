<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Category;

class Listing extends Model
{
    public function category(){
        return $this->belongsTo('App\Category');
    }
    public function location(){
        return $this->belongsTo('App\Location');
    }

    public function user(){
        return $this->belongsTo('App\User');
    }
}
