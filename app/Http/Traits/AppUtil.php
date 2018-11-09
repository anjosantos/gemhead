<?php
namespace App\Http\Traits;

use Illuminate\Http\Request;
use App\User;
use App\Message;
use Auth;

trait AppUtil{
    function checkIfAdmin(){
        if(Auth::user()->isadmin == 0){
            return redirect("/listing/all")->with("error", "Unauthorized Page")->send();
        }
    }

    function getNumberUnreadMessages(){
        $userId = Auth::user()->id;
        $count = Message::where([['r_user_id', '=', $userId],['seen', '=', 0]])->get()->count();
        return $count;
    }
}