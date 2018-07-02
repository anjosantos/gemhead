<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Listing;
use App\Category;
use App\Location;
use App\AttributeListing;
use Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\Paginator;

class ListingsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('show');
    }

    /**
     * Display all listings.
     *
     * @return \Illuminate\Http\Response
     */
    public function getAll()
    {
        $userId = Auth::id();
        $categories = Category::pluck('name', 'id');
        $locations = Location::pluck('city', 'id');
        $descOrAsc = '';

        $page = Input::get('page', 1);
		$paginate = 9;

        $listings = new Listing;

        $listings = $listings->where('status', 'active');

        if(request()->has('q')){
            $que = request('q');
            $queries = explode(' ', $que);
            foreach($queries as $query){
                //$templisting = new Listing;
                //$temp = $templisting->where('title', 'like', '%'.$query.'%')->orWhere('description', 'like', '%'.$query.'%');
                //$listings = $listings->union($temp);
                //$listings = $listings->Where('title', 'like', '%'.$query.'%')->orWhere('description', 'like', '%'.$query.'%');
            }
            $listings = $listings->where('title', 'like', '%'.$que.'%')->orWhere('description', 'like', '%'.$que.'%');
            
        }

        if(request()->has('category') && request('category') != ''){
            $listings = $listings->where('category_id', request('category'));
        }

        if(request()->has('location') && request('location') != ''){
            $listings = $listings->where('location_id', request('location'));
        }

        if(request()->has('sort') && request('sort') != ''){
            $sortValue = request('sort');
            $sortValueSplit = explode('_', $sortValue);
            $descOrAsc = $sortValueSplit[1];
            $listings = $listings->orderBy($sortValueSplit[0], $descOrAsc);
        }

        
        //$slice = array_slice($listings->get()->toArray(), $paginate * ($page - 1), $paginate);
        //$listings = new Paginator($slice , $paginate);

        $listings = $listings->paginate(9)->appends([
            'location' => request('location'),
            'category' => request('category'),
            'sort' => request('sort'),
            'q' => request('q')
        ]);

        return view('app.home')
        ->with('locations', $locations)
        ->with('categories', $categories)
        ->with('listings', $listings);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $userId = Auth::id();
        $listings = Listing::where('user_id', '=', $userId)->paginate(5);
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
            'description' => 'required',
            'image' => 'image|nullable|max:1999'
        ]);
        $location = Location::where([
                        ['country', '=', $request->input('country')],
                        ['province', '=', $request->input('province')],
                        ['city', '=', $request->input('city')]
                        ])->first();

        //Handle File Upload
        if($request->hasFile('image')){
            //Get FileName
            $filenameWithExt = $request->file('image')->getClientOriginalName();
            //Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            //Get just ext
            $extension = $request->file('image')->getClientOriginalExtension();
            
            $fileNameToStore = $filename.'_'.time().'.'.$extension;
            //File Upload
            $path = $request->file('image')->storeAs('public/images',$fileNameToStore);
        }else{
            $fileNameToStore = "noimage.jpg";
        }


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
        $listing->status = 'inactive';
        $listing->image = $fileNameToStore;
        $listing->save();

        //Create new Attribute Listing
        $category = Category::find($listing->category_id);
        $attributes = $category->attributes;
        foreach ($attributes as $attribute) {
            $attributelisting = new AttributeListing;
            $attributelisting->attribute_id = $attribute->id;
            $attributelisting->listing_id = $listing->id;
            $attributelisting->choice = $request->input(strtolower(str_replace(' ', '_', $attribute->name)));
            $attributelisting->save();
        }        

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
        $countries = Location::groupBy('country')->where('id', '=', $listing->location->id)->pluck('country','country');
        $provinces = Location::groupBy('province')->where([
            ['id', '=', $listing->location->id],
            ['country', '=', $listing->location->country]
            ])->pluck('province','province');
        $cities = Location::groupBy('city')->where([
            ['id', '=', $listing->location->id],
            ['country', '=', $listing->location->country],
            ['province', '=', $listing->location->province]
            ])->pluck('city','city');
        
        $category = Category::find($listing->category_id);
        $attributes = $category->attributes;
        /*$citieshtml = '<option selected="selected" value="">Pick a City...</option>';*/
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributeshtml = $attributeshtml . '<div class="form-group">
            <label for="'.strtolower($attribute->name).'">'.$attribute->name.'</label>
            <select class="form-control" id="'.strtolower($attribute->name).'" disabled="disabled" name="'.strtolower($attribute->name).'">';
            $values = $attribute->values;
            foreach ($values as $value) {
                

                $attributelisting = AttributeListing::where([
                    ['attribute_id', '=', $value->attribute_id],
                    ['listing_id', '=', $listing->id]
                    ])->get()->first();
                if($attributelisting != ""){
                    if($attributelisting->choice == $value->value){
                        $attributeshtml = $attributeshtml . '<option value="'.$value->value.'" ';
                        $attributeshtml = $attributeshtml . 'selected="selected" ';
                        $attributeshtml = $attributeshtml .'>'.$value->value.'</option>';       
                    }
                }
                   
                
            }
            $attributeshtml = $attributeshtml . '</select></div>';
        }
        if(isset(Auth::user()->email) && Auth::user()->id != $listing->user_id){
            $listingCurrentViews = $listing->views;
            $listingCurrentViews++;
            $listing->views = $listingCurrentViews;
            $listing->save();
        }
        

        return view('app.listing.show')
            ->with('listing', $listing)
            ->with('categories', $categories)
            ->with('countries', $countries)
            ->with('provinces', $provinces)
            ->with('cities', $cities)
            ->with('attributeshtml', $attributeshtml);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $listing = Listing::find($id);
        $categories = Category::pluck('name', 'id');
        $countries = Location::groupBy('country')->pluck('country','country');
        $provinces = Location::groupBy('province')->where('country', '=', $listing->location->country)->pluck('province','province');
        $cities = Location::groupBy('city')->where([
            ['country', '=', $listing->location->country],
            ['province', '=', $listing->location->province]
            ])->pluck('city','city');
        
        $category = Category::find($listing->category_id);
        $attributes = $category->attributes;
        /*$citieshtml = '<option selected="selected" value="">Pick a City...</option>';*/
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributeshtml = $attributeshtml . '<div class="form-group">
            <label for="'.strtolower($attribute->name).'">'.$attribute->name.'</label>
            <select class="form-control" id="'.strtolower($attribute->name).'" name="'.strtolower($attribute->name).'">';
            $values = $attribute->values;
            foreach ($values as $value) {
                $attributeshtml = $attributeshtml . '<option value="'.$value->value.'" ';

                $attributelisting = AttributeListing::where([
                    ['attribute_id', '=', $value->attribute_id],
                    ['listing_id', '=', $listing->id]
                    ])->get()->first();
                if($attributelisting != ""){
                    if($attributelisting->choice == $value->value){
                        $attributeshtml = $attributeshtml . 'selected="selected" ';
                                        
                    }
                }
                   
                $attributeshtml = $attributeshtml .'>'.$value->value.'</option>';
            }
            $attributeshtml = $attributeshtml . '</select></div>';
        }
        
        
        
            if(auth()->user()->id !==$listing->user_id){
            return redirect('/listing')->with('error','Unauthorized Page');
        }

        return view('app.listing.edit')
            ->with('listing', $listing)
            ->with('categories', $categories)
            ->with('countries', $countries)
            ->with('provinces', $provinces)
            ->with('cities', $cities)
            ->with('attributeshtml', $attributeshtml);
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

        //Handle File Upload
        if($request->hasFile('image')){
            //Get FileName
            $filenameWithExt = $request->file('image')->getClientOriginalName();
            //Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            //Get just ext
            $extension = $request->file('image')->getClientOriginalExtension();
            
            $fileNameToStore = $filename.'_'.time().'.'.$extension;
            //File Upload
            $path = $request->file('image')->storeAs('public/images',$fileNameToStore);
        }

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
        $listing->status = 'inactive';
        if($request->hasFile('image')){
            if($listing->image != 'noimage.jpg'){
                //Delete Image
                Storage::delete('public/images/'.$listing->image);
            }
            $listing->image = $fileNameToStore;
        }
        $listing->save();
        

        //Create new Attribute Listing
        $attributelistings = AttributeListing::where([
            ['listing_id', '=', $listing->id]
            ]);
        $attributelistings->delete();
        $category = Category::find($listing->category_id);
        $attributes = $category->attributes;
        foreach ($attributes as $attribute) {
            $attributelisting = new AttributeListing;
            $attributelisting->attribute_id = $attribute->id;
            $attributelisting->listing_id = $listing->id;
            $attributelisting->choice = $request->input(strtolower($attribute->name));
            $attributelisting->save();
        }  

        return redirect('/listing')->with('success','Listing Updated');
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

        if($listing->image != 'noimage.jpg'){
            //Delete Image
            Storage::delete('public/images/'.$listing->image);
        }

        //Create new Attribute Listing
        $attributelistings = AttributeListing::where([
            ['listing_id', '=', $listing->id]
            ]);
        $attributelistings->delete();

        if(auth()->user()->id !==$listing->user_id){
            return redirect('/listing')->with('error','Unauthorized Page');
        }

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
    public function getCategories(){
        $categoryID = Route::input('category');
        $category = Category::find($categoryID);
        $attributes = $category->attributes;
        /*$citieshtml = '<option selected="selected" value="">Pick a City...</option>';*/
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributeshtml = $attributeshtml . '<div class="form-group">
            <label for="'.strtolower($attribute->name).'">'.$attribute->name.'</label>
            <select class="form-control" id="'.strtolower($attribute->name).'" name="'.strtolower($attribute->name).'">
            <option selected="selected" value="">Pick a '.$attribute->name.'...</option>';
            $values = $attribute->values;
            foreach ($values as $value) {
                $attributeshtml = $attributeshtml . '<option value="'.$value->value.'">'.$value->value.'</option>';
            }
            $attributeshtml = $attributeshtml . '</select></div>';
        }
        return response()->json(array('attributes'=> $attributeshtml), 200);
    }
    public function removeImage(){
        $lid = Route::input('lid');
        $listing = Listing::find($lid);
        if($listing->image != 'noimage.jpg'){
            //Delete Image
            Storage::delete('public/images/'.$listing->image);
        }
        $listing->image = 'noimage.jpg';
        $listing->save();

        return redirect('/listing/'.$lid.'/edit')->with('success','Image Deleted');   
    }
}
