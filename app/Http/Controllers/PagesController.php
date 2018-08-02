<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function getLanding(){
        return view('landing');
    }
    public function getAbout(){
        return view('misc.about');
    }
    public function getHome(){
        return view('app.listing.all');
    }
    public function getLogin(){
        return view('login');
    }
    public function getRegister(){
        return view('register');
    }
    public function getLocation(){
        return view('app.location');
    }
    public function getError(){
        return view('errors.error');
    }
}
