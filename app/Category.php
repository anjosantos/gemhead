<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function attributes(){
        return $this->belongsToMany('App\Attribute');
    }
}
