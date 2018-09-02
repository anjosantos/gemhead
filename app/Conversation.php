<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    public function messages(){
        return $this->hasMany('App\Message');
    }
    public function user(){
        return $this->belongsTo('App\User', 'user_id');
    }
    public function user2(){
        return $this->belongsTo('App\User', 'r_user_id');
    }
    public function listing(){
        return $this->belongsTo('App\Listing');
    }
}
