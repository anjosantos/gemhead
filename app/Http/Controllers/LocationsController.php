<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Location;
use App\Log;
use App\Http\Traits\AppUtil;
use Auth;
use Config;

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
        $this->middleware('testauth');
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
        return view('app.location.index')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('locations', $locations);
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

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LOCATION');
        $log->action = Config::get('constants.action.CREATE');
        $log->description = 'Create Location - '.$location;
        $log->save();

        return redirect('/location')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Location Created');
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
        return view('app.location.show')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('location', $location);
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
        $old_location = clone $location;
        $location->country = $request->input('country');
        $location->province = $request->input('province');
        $location->city = $request->input('city');
        $location->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LOCATION');
        $log->action = Config::get('constants.action.UPDATE');
        $log->description = 'Update Location - FROM: '.$old_location.' TO: '.$location;
        $log->save();

        return redirect('/location')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Location Updated');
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

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LOCATION');
        $log->action = Config::get('constants.action.DELETE');
        $log->description = 'Delete Location - '.$location;
        $log->save();

        $location->delete();

        return redirect('/location')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Location Deleted');
    }
}
