<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Location;
use App\Http\Traits\AppUtil;

class LocationsController extends Controller
{
    use AppUtil;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->checkIfAdmin();
        $locations = Location::paginate(10);
        return view('app.location.index')->with('locations', $locations);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->checkIfAdmin();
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $this->checkIfAdmin();
        $location = Location::find($id);
        return view('app.location.show')->with('location', $location);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->checkIfAdmin();
        $this->validate($request, [
            'country' => 'required',
            'province' => 'required',
            'city' => 'required'
        ]);

        //Update new Location
        $location = Location::find($id);
        $location->country = $request->input('country');
        $location->province = $request->input('province');
        $location->city = $request->input('city');
        $location->save();

        return redirect('/location')->with('success','Location Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->checkIfAdmin();
        $location = Location::find($id);
        $location->delete();

        return redirect('/location')->with('success','Location Deleted');
    }
}
