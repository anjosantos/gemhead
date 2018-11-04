<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Config;
use App\Listing;

class PagesController extends Controller
{
    public function getLanding(){
        $listings = new Listing;
        $listings = $listings->where('status', Config::get('constants.activity_status.ACTIVE'));
        $listings = $listings->orderBy('created_at', 'desc')->get();
        return view('landing')->with('listings', $listings);
    }
    public function getHowitworks(){
        return view('misc.howitworks');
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
    public function getTerms(){
        return view('misc.terms');
    }
    public function getDataprivacy(){
        return view('misc.dataprivacy');
    }
    public function getLocation(){
        return view('app.location');
    }
    public function getError(){
        return view('errors.error');
    }
}
