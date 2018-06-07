<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Listing;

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
        return view('app.listing.create');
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

        //Create new Listing
        $listing = new Listing;
        $listing->user_id = 0;//to be changed
        $listing->category_id = 0;
        $listing->location_id = 0;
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
        return view('app.listing.show')->with('listing', $listing);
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

        //Update new Listing
        $listing = Listing::find($id);
        $listing->user_id = 0;//to be changed
        $listing->category_id = 0;
        $listing->location_id = 0;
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
}
