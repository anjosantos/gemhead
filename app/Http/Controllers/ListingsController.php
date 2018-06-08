<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Listing;
use App\Category;
use App\Location;
use Auth;

class ListingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listings = Listing::all();
        return view('app.listing.index')->with('listings', $listings);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::pluck('name', 'id');
        $countries = Location::groupBy('country')->pluck('country','country');
        return view('app.listing.create')
            ->with('categories', $categories)
            ->with('countries', $countries);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'condition' => 'required',
            'budget' => 'required',
            'description' => 'required'
        ]);
        $location = Location::where([
                        ['country', '=', $request->input('country')],
                        ['province', '=', $request->input('province')],
                        ['city', '=', $request->input('city')]
                        ])->first();

        //Create new Listing
        $listing = new Listing;
        $listing->user_id = Auth::user()->id;
        $listing->category_id = $request->input('category');
        $listing->location_id = $location->id;
        $listing->title = $request->input('title');
        $listing->condition = $request->input('condition');
        $listing->budget = $request->input('budget');
        $listing->description = $request->input('description');
        $listing->views = 0;
        $listing->clicks = 0;
        $listing->status = 'Inactive';
        $listing->save();

        return redirect('/listing')->with('success','Listing Created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $listing = Listing::find($id);
        $categories = Category::pluck('name', 'id');
        $countries = Location::groupBy('country')->pluck('country','country');
        $provinces = Location::groupBy('province')->where('country', '=', $listing->location->country)->pluck('province','province');
        $cities = Location::groupBy('city')->where([
            ['country', '=', $listing->location->country],
            ['province', '=', $listing->location->province]
            ])->pluck('city','city');
        return view('app.listing.show')
            ->with('listing', $listing)
            ->with('categories', $categories)
            ->with('countries', $countries)
            ->with('provinces', $provinces)
            ->with('cities', $cities);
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
        $this->validate($request, [
            'title' => 'required',
            'condition' => 'required',
            'budget' => 'required',
            'description' => 'required'
        ]);

        $location = Location::where([
            ['country', '=', $request->input('country')],
            ['province', '=', $request->input('province')],
            ['city', '=', $request->input('city')]
            ])->first();

        //Update new Listing
        $listing = Listing::find($id);
        $listing->user_id = Auth::user()->id;
        $listing->category_id = $request->input('category');
        $listing->location_id = $location->id;
        $listing->title = $request->input('title');
        $listing->condition = $request->input('condition');
        $listing->budget = $request->input('budget');
        $listing->description = $request->input('description');
        $listing->views = 0;
        $listing->clicks = 0;
        $listing->status = 'Inactive';
        $listing->save();

        return redirect('/listing')->with('success','Listing Created');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $listing = Listing::find($id);
        $listing->delete();

        return redirect('/listing')->with('success','Listing Deleted');
    }
    public function getProvinces(){
        $country = Route::input('country');
        $provinces = Location::groupBy('province')->where('country', '=', $country)->pluck('province','province');
        $provinceshtml = '<option selected="selected" value="">Pick a Province...</option>';
        foreach ($provinces as $province) {
            $provinceshtml = $provinceshtml . '<option value="'.$province.'">'.$province.'</option>';
        }
        return response()->json(array('provinces'=> $provinceshtml), 200);
    }
    public function getCities(){
        $province = Route::input('province');
        $country = Route::input('country');
        $cities = Location::groupBy('city')->where([
            ['country', '=', $country],
            ['province', '=', $province]
            ])->pluck('city','city');
        $citieshtml = '<option selected="selected" value="">Pick a City...</option>';
        foreach ($cities as $city) {
            $citieshtml = $citieshtml . '<option value="'.$city.'">'.$city.'</option>';
        }
        return response()->json(array('cities'=> $citieshtml), 200);
    }
}
