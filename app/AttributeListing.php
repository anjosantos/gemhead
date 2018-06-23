<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AttributeListing extends Model
{
    public function attribute(){
        return $this->belongsTo('App\Attribute');
    }
    public function listing(){
        return $this->belongsTo('App\Listing');
    }
}
