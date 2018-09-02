<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    public function user(){
        return $this->belongsTo('App\User', 'user_id');
    }
    public function receiver(){
        return $this->belongsTo('App\User', 'r_user_id');
    }
    public function conversation(){
        return $this->belongsTo('App\Conversation');
    }
}
