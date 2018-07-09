<?php
namespace App\Http\Traits;

use Illuminate\Http\Request;
use App\User;
use Auth;

trait AppUtil{
    function checkIfAdmin(){
        if(Auth::user()->isadmin == 0){
            return redirect("/listing/all")->with("error", "Unauthorized Page")->send();
        }
    }
}