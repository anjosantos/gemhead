<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Location;

class LocationsController extends Controller
{
    function submit(Request $request){
        $this->validate($request, [
            'country' => 'required',
            'province' => 'required',
            'city' => 'required'
        ]);

        //Create new Location
        $location = new Location;
        $location->country = $request->input('country');
        $location->province = $request->input('province');
        $location->city = $request->input('city');
        $location->save();

        return redirect('/location')->with('success','Location Created');
    }

    function getLocations(){
        $locations = Location::all();

        return view('app.location')->with('locations', $locations);
    }
}
