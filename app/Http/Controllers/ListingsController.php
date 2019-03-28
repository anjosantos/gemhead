<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Listing;
use App\Category;
use App\Location;
use App\AttributeListing;
use App\User;
use App\Log;
use Auth;
use Config;
use DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\Paginator;
use App\Utility\UnionPaginator;
use App\Http\Traits\AppUtil;
use Intervention\Image\ImageManagerStatic as Image;

class ListingsController extends Controller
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
        $this->middleware('auth')->except('show', 'getAll', 'getAllCategory');
    }

    /**
     * Display all listings.
     *
     * @return \Illuminate\Http\Response
     */
    public function getAll()
    {
        $userId = Auth::id();
        $categories = Category::orderBy('subname', 'ASC')->pluck('subname', 'id');
        $locations = Location::pluck('city', 'id');
        $country = Config::get('constants.default.COUNTRY');
        $alllocations = Location::where('country', '=', $country)->
            orderBy('province', 'ASC')->
            orderBy('city', 'ASC')->
            get();
        $provincesManila = DB::table('locations')
            ->groupBy('province')
            ->where([['country', '=', $country],['province', '=', 'Metro Manila']])
            ->orderBy('province', 'ASC')
            ->pluck('province');
        $provincesOutsideManila = DB::table('locations')
            ->groupBy('province')
            ->where([['country', '=', $country],['province', '<>', 'Metro Manila']])
            ->orderBy('province', 'ASC')
            ->pluck('province');

        $alllocationsHtml = view('app.listing.ajax.locationselect')
            ->with('provincesManila', $provincesManila)
            ->with('provincesOutsideManila', $provincesOutsideManila)
            ->with('locations', $alllocations)
            ->render();
        $descOrAsc = '';

        $page = Input::get('page', 1);
		$paginate = 9;

        $listings = new Listing;

        $listings = $listings->where('status', Config::get('constants.activity_status.ACTIVE'));
        $mobilesort = true;
        $conditions = Config::get('constants.conditions');
        $first = true;
        $parameters = [];

        if(request()->has('q') && request('q') != ''){
            $parameters['q'] = request('q');
            $que = request('q');
            $queries = explode(' ', $que);
            foreach($queries as $q){
                $templisting = new Listing;
                if(request()->has('category') && request('category') != ''){
                    $templisting = $templisting->where('category_id', request('category'));
                }

                if(request()->has('location') && request('location') != ''){
                    // $listings = $listings->where('location_id', request('location'));
                    $locationValue = request('location');
                    $locationValueSplit = explode(',', $locationValue);
                    // $listings = $listings->whereIn('location_id', $locationValueSplit);
                    $user_ids = User::whereHas('locations', function($q) use ($locationValueSplit){
                        $q->whereIn('location_id', $locationValueSplit);
                    })->pluck('id');
                    $listings = $listings->whereIn('user_id', $user_ids);
                }

                $conditionvalue_rqt = [0];
                if(request()->has('condition') && request('condition') != ''){
                    $conditionValue = request('condition');
                    if($conditionValue != "0"){
                        $conditionValueSplit = explode(',', $conditionValue);
                        $conditionvalue_rqt = $conditionValueSplit;
                        $templisting = $templisting->whereIn('condition', $conditionValueSplit);
                    }
                }
                if($first){
                    $listings = $templisting->where('status', Config::get('constants.activity_status.ACTIVE'))
                    ->where(function ($query) use ($q) {
                        $query->where('title', 'like', '%'.$q.'%')
                            ->orWhere('description', 'like', '%'.$q.'%');
                    });
                    $first = false;
                }else{
                    $temp = $templisting->where('status', Config::get('constants.activity_status.ACTIVE'))
                    ->where(function ($query) use ($q) {
                        $query->where('title', 'like', '%'.$q.'%')
                            ->orWhere('description', 'like', '%'.$q.'%');
                    });
                    $listings = $listings->union($temp);
                }
            }
        }else{

            if(request()->has('category') && request('category') != ''){
                $listings = $listings->where('category_id', request('category'));
            }

            if(request()->has('location') && request('location') != ''){
                // $listings = $listings->where('location_id', request('location'));
                $locationValue = request('location');
                $locationValueSplit = explode(',', $locationValue);
                // $listings = $listings->whereIn('location_id', $locationValueSplit);
                $user_ids = User::whereHas('locations', function($q) use ($locationValueSplit){
                    $q->whereIn('location_id', $locationValueSplit);
                })->pluck('id');
                $listings = $listings->whereIn('user_id', $user_ids);

            }

            $conditionvalue_rqt = [0];
            if(request()->has('condition') && request('condition') != ''){
                $conditionValue = request('condition');
                if($conditionValue != "0"){
                    $conditionValueSplit = explode(',', $conditionValue);
                    $conditionvalue_rqt = $conditionValueSplit;
                    $listings = $listings->whereIn('condition', $conditionValueSplit);
                }
            }
        }

        if(request()->has('category') && request('category') != ''){
            $parameters['category'] = request('category');
        }

        if(request()->has('location') && request('location') != ''){
            $parameters['location'] = request('location');
        }

        if(request()->has('condition') && request('condition') != ''){
            $parameters['condition'] = request('condition');
        }


        $sortvalue_rqt = "latest_desc";
        if(request()->has('sort') && request('sort') != ''){
            $parameters['sort'] = request('sort');
            $sortValue = request('sort');
            $sortvalue_rqt = $sortValue;
            $sortValueSplit = explode('_', $sortValue);
            $descOrAsc = $sortValueSplit[1];
            $listings = $listings->orderBy($sortValueSplit[0], $descOrAsc);
        }else{
            $listings = $listings->orderBy('created_at', 'desc');
        }

        $page = 1;
        if(request()->has('page') && request('page') != ''){
            $page = request('page');
        }

        //Logs
        $log = new Log;
        if(isset(Auth::user()->email)){
            $log->user_id = Auth::user()->id;
        } else {
            $log->user_id = "0";
        }
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.SEARCHALL');
        $log->description = 'Search All - '.json_encode($parameters);
        $log->save();

        $paginator = new UnionPaginator();
        $response = $paginator
        ->setQuery($listings)
        ->setCurrentPage($page)
        ->setPerPage(9)
        ->getPaginate();
        $response["pagination"] = $paginator->links(); // html paginator
        $response["pagination_json"] = $paginator->linksJson(); // Json paginator
        // return response()->json(
        //     $response
        // );

        $title = "Search for what people are looking for | gemhead.app";
        $seoprimary = Config::get('constants.seo.ALLGEMS.PRIMARY');
        $seoprimary['TITLE'] = $title;
        $seoopengraph = Config::get('constants.seo.ALLGEMS.OG');
        $seoopengraph['TITLE'] = $title;
        $seotwitter = Config::get('constants.seo.ALLGEMS.TWITTER');
        $seotwitter['TITLE'] = $title;

        return view('app.listing.all')
            ->with('seoprimary', $seoprimary)
            ->with('seoopengraph', $seoopengraph)
            ->with('seotwitter', $seotwitter)
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('locations', $locations)
            ->with('alllocationsHtml', $alllocationsHtml)
            ->with('categories', $categories)
            ->with('listings', $listings)
            ->with('conditions', $conditions)
            ->with('mobilesort', $mobilesort)
            ->with('sortvalue_rqt', $sortvalue_rqt)
            ->with('conditionvalue_rqt', $conditionvalue_rqt)
            ->with('response', $response);
    }
/**
     * Display all listings.
     *
     * @return \Illuminate\Http\Response
     */
    public function getAllCategory()
    {
        $cid = Route::input('cid');
        $category = Category::find($cid);
        $userId = Auth::id();
        $categories = Category::orderBy('subname', 'ASC')->pluck('subname', 'id');
        $country = Config::get('constants.default.COUNTRY');
        $alllocations = Location::where('country', '=', $country)->
            orderBy('province', 'ASC')->
            orderBy('city', 'ASC')->
            get();
        $provincesManila = DB::table('locations')
            ->groupBy('province')
            ->where([['country', '=', $country],['province', '=', 'Metro Manila']])
            ->orderBy('province', 'ASC')
            ->pluck('province');
        $provincesOutsideManila = DB::table('locations')
            ->groupBy('province')
            ->where([['country', '=', $country],['province', '<>', 'Metro Manila']])
            ->orderBy('province', 'ASC')
            ->pluck('province');

        $alllocationsHtml = view('app.listing.ajax.locationselect')
            ->with('provincesManila', $provincesManila)
            ->with('provincesOutsideManila', $provincesOutsideManila)
            ->with('locations', $alllocations)
            ->render();
        $descOrAsc = '';

        $page = Input::get('page', 1);
		$paginate = 9;

        $listings = new Listing;
        $mobilesort = true;
        $conditions = Config::get('constants.conditions');

        $requests = [
            'location' => request('location'),
            'category' => request('category'),
            'sort' => request('sort'),
            'q' => request('q')
        ];


        $listings = $listings->where([
            ['status', '=',Config::get('constants.activity_status.ACTIVE')],
            ['category_id', '=',$cid]
            ]);

        $first = true;
        $parameters = [];

        if(request()->has('q') && request('q') != ''){
            $parameters['q'] = request('q');
            $que = request('q');
            $queries = explode(' ', $que);
            foreach($queries as $q){
                $templisting = new Listing;

                //For Attribute Filters
                $attributes = $category->attributes;
                $attributeshtml = '';
                $attributesvalue_rqt = [];
                foreach ($attributes as $attribute) {
                    if(request()->has(strtolower(str_replace(' ', '_', $attribute->name)))){
                        $choice = request(strtolower(str_replace(' ', '_', $attribute->name)));
                        $parameters[strtolower(str_replace(' ', '_', $attribute->name))] = $choice;
                        if($choice != ""){
                            $choiceValueSplit = explode(',', $choice);
                            // array_push($attributesvalue_rqt, [ => $choiceValueSplit]);
                            $attributesvalue_rqt[strtolower(str_replace(' ', '_', $attribute->name))] = $choiceValueSplit;
                            $requests[strtolower(str_replace(' ', '_', $attribute->name))] = $choice;
                            $templisting = $templisting->whereHas('attributelistings', function ($query) use ($choiceValueSplit) {
                                $query->whereIn('choice', $choiceValueSplit);
                            });
                            //return $listings->get();
                        }
                    }
                }

                if(request()->has('location') && request('location') != ''){
                    // $listings = $listings->where('location_id', request('location'));
                    $locationValue = request('location');
                    $locationValueSplit = explode(',', $locationValue);
                    // $listings = $listings->whereIn('location_id', $locationValueSplit);
                    $user_ids = User::whereHas('locations', function($q) use ($locationValueSplit){
                        $q->whereIn('location_id', $locationValueSplit);
                    })->pluck('id');
                    $listings = $listings->whereIn('user_id', $user_ids);
                }


                $conditionvalue_rqt = [0];
                if(request()->has('condition') && request('condition') != ''){
                    $conditionValue = request('condition');
                    if($conditionValue != "0"){
                        $conditionValueSplit = explode(',', $conditionValue);
                        $conditionvalue_rqt = $conditionValueSplit;
                        $templisting = $templisting->whereIn('condition', $conditionValueSplit);
                    }
                }

                if($first){
                    $listings = $templisting->where([
                        ['status', '=',Config::get('constants.activity_status.ACTIVE')],
                        ['category_id', '=',$cid]
                        ])
                        ->where(function ($query) use ($q) {
                            $query->where('title', 'like', '%'.$q.'%')
                                ->orWhere('description', 'like', '%'.$q.'%');
                        });
                    $first = false;
                }else{
                    $temp = $templisting->where([
                        ['status', '=',Config::get('constants.activity_status.ACTIVE')],
                        ['category_id', '=',$cid]
                        ])
                        ->where(function ($query) use ($q) {
                            $query->where('title', 'like', '%'.$q.'%')
                                ->orWhere('description', 'like', '%'.$q.'%');
                        });
                    $listings = $listings->union($temp);
                }
            }
        }else{

            //For Attribute Filters
            $attributes = $category->attributes;
            $attributeshtml = '';
            $attributesvalue_rqt = [];
            foreach ($attributes as $attribute) {
                if(request()->has(strtolower(str_replace(' ', '_', $attribute->name)))){
                    $choice = request(strtolower(str_replace(' ', '_', $attribute->name)));
                    if($choice != ""){
                        $choiceValueSplit = explode(',', $choice);
                        // array_push($attributesvalue_rqt, [ => $choiceValueSplit]);
                        $attributesvalue_rqt[strtolower(str_replace(' ', '_', $attribute->name))] = $choiceValueSplit;
                        $requests[strtolower(str_replace(' ', '_', $attribute->name))] = $choice;
                        $listings = $listings->whereHas('attributelistings', function ($query) use ($choiceValueSplit) {
                            $query->whereIn('choice', $choiceValueSplit);
                        });
                        //return $listings->get();
                    }
                }
            }

            if(request()->has('location') && request('location') != ''){
                // $listings = $listings->where('location_id', request('location'));
                $locationValue = request('location');
                $locationValueSplit = explode(',', $locationValue);
                // $listings = $listings->whereIn('location_id', $locationValueSplit);
                $user_ids = User::whereHas('locations', function($q) use ($locationValueSplit){
                    $q->whereIn('location_id', $locationValueSplit);
                })->pluck('id');
                $listings = $listings->whereIn('user_id', $user_ids);
            }

            $conditionvalue_rqt = [0];
            if(request()->has('condition') && request('condition') != ''){
                $conditionValue = request('condition');
                if($conditionValue != "0"){
                    $conditionValueSplit = explode(',', $conditionValue);
                    $conditionvalue_rqt = $conditionValueSplit;
                    $listings = $listings->whereIn('condition', $conditionValueSplit);
                }
            }
        }

        if(request()->has('category') && request('category') != ''){
            $parameters['category'] = request('category');
        }

        if(request()->has('location') && request('location') != ''){
            $parameters['location'] = request('location');
        }

        if(request()->has('condition') && request('condition') != ''){
            $parameters['condition'] = request('condition');
        }

        $sortvalue_rqt = "latest_desc";
        if(request()->has('sort') && request('sort') != ''){
            $parameters['sort'] = request('sort');
            $sortValue = request('sort');
            $sortvalue_rqt = $sortValue;
            $sortValueSplit = explode('_', $sortValue);
            $descOrAsc = $sortValueSplit[1];
            $listings = $listings->orderBy($sortValueSplit[0], $descOrAsc);
        }else{
            $listings = $listings->orderBy('created_at', 'desc');
        }

        $page = 1;
        if(request()->has('page') && request('page') != ''){
            $page = request('page');
        }

        //Logs
        $log = new Log;
        if(isset(Auth::user()->email)){
            $log->user_id = Auth::user()->id;
        } else {
            $log->user_id = "0";
        }
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.SEARCHCAT');
        $log->description = 'Search Category('.$category->subname.') - '.json_encode($parameters);
        $log->save();

        $paginator = new UnionPaginator();
        $response = $paginator
        ->setQuery($listings)
        ->setCurrentPage($page)
        ->setPerPage(9)
        ->getPaginate();
        $response["pagination"] = $paginator->links(); // html paginator
        $response["pagination_json"] = $paginator->linksJson(); // Json paginator

        // $count = $listings->count();
        // $listings = $listings->paginate(9)->appends($requests);

        $title = "Search for what people are looking for | gemhead.app";
        $seoprimary = Config::get('constants.seo.ALLGEMS.PRIMARY');
        $seoprimary['TITLE'] = $title;
        $seoopengraph = Config::get('constants.seo.ALLGEMS.OG');
        $seoopengraph['TITLE'] = $title;
        $seotwitter = Config::get('constants.seo.ALLGEMS.TWITTER');
        $seotwitter['TITLE'] = $title;

        return view('app.listing.all')
            ->with('seoprimary', $seoprimary)
            ->with('seoopengraph', $seoopengraph)
            ->with('seotwitter', $seotwitter)
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('cid', $cid)
            ->with('categories', $categories)
            ->with('category', $category)
            ->with('alllocationsHtml', $alllocationsHtml)
            ->with('listings', $listings)
            ->with('conditions', $conditions)
            ->with('mobilesort', $mobilesort)
            ->with('sortvalue_rqt', $sortvalue_rqt)
            ->with('attributesvalue_rqt', $attributesvalue_rqt)
            ->with('conditionvalue_rqt', $conditionvalue_rqt)
            ->with('response', $response);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $userId = Auth::id();
        $listings = Listing::where([['user_id', '=', $userId],['status', '!=', Config::get('constants.activity_status.DELETED')]])
            ->orderBy('status', 'asc')
            ->orderBy('updated_at', 'desc')
            ->paginate(6);
        $modals = [];

        $modalActivate["id"] = "modalActivateListing";
        $modalActivate["form"] = "modalActivateListingForm";
        $modalActivate["primaryBtnId"] = "modalActivateListingBtn";
        $modalActivate["title"] = "Activate Gem";
        $modalActivate["body"] = "Do you wish to Activate this Gem?";
        $modalActivate["primaryBtn"] = "Activate";
        $modalActivate["closeBtn"] = "Cancel";
        array_push($modals, $modalActivate);

        $modalDeactivate["id"] = "modalDeactivateListing";
        $modalDeactivate["form"] = "modalDeactivateListingForm";
        $modalDeactivate["primaryBtnId"] = "modalDeactivateListingBtn";
        $modalDeactivate["title"] = "Deactivate Gem";
        $modalDeactivate["body"] = "Do you wish to Deactivate this Gem?";
        $modalDeactivate["primaryBtn"] = "Deactivate";
        $modalDeactivate["closeBtn"] = "Cancel";
        array_push($modals, $modalDeactivate);

        $modalDelete["id"] = "modalDeleteListing";
        $modalDelete["form"] = "modalDeleteListingForm";
        $modalDelete["primaryBtnId"] = "modalDeleteListingBtn";
        $modalDelete["title"] = "Delete Gem";
        $modalDelete["body"] = "Do you wish to Delete this Gem?";
        $modalDelete["primaryBtn"] = "Delete";
        $modalDelete["closeBtn"] = "Cancel";
        array_push($modals, $modalDelete);

        return view('app.listing.index')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('listings', $listings)
            ->with('modals', $modals);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // $categories = Category::pluck('name', 'id');
        $categories = Category::orderBy('subname', 'ASC')->get();
        $countries = Location::groupBy('country')->pluck('country','country');
        $locations = Location::orderBy('country', 'ASC')->
            orderBy('province', 'ASC')->
            orderBy('city', 'ASC')->
            get();
        $default = Config::get('constants.default.COUNTRY');
        $conditions = Config::get('constants.conditions');
        $title = "";
        if($request->input('title') != null){
            $title = $request->input('title');
        }

        $alerts = [];

        $budgetNumeric["id"] = "alertBudgetNumeric";
        $budgetNumeric["title"] = "Alert";
        $budgetNumeric["body"] = "Budget should be numeric!";
        $budgetNumeric["primaryBtn"] = "Ok";
        array_push($alerts, $budgetNumeric);

        $cityRequired["id"] = "alertCityRequired";
        $cityRequired["title"] = "Alert";
        $cityRequired["body"] = "City (Preferred Meetups) field is required!";
        $cityRequired["primaryBtn"] = "Ok";
        array_push($alerts, $cityRequired);

        return view('app.listing.create')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('default', $default)
            ->with('categories', $categories)
            ->with('locations', $locations)
            ->with('conditions', $conditions)
            ->with('countries', $countries)
            ->with('alerts', $alerts)
            ->with('title', $title);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $rules = [
            'title' => 'required',
            'category' => 'required',
        ];
        if($request->input('category') != ""){
            $category = Category::find($request->input('category'));
        }
        $this->validate($request, $rules);

        //Create new Listing
        $listing = new Listing;
        $listing->user_id = Auth::user()->id;
        $listing->category_id = $request->input('category');
        $listing->title = $request->input('title');
        $listing->condition = 0;
        $listing->budget = 0;
        $listing->description = "None";
        $listing->views = 0;
        $listing->clicks = 0;
        $listing->status = Config::get('constants.activity_status.ACTIVE');
        $randnumber = rand(0,4);
        $listing->image = Config::get('constants.placeholder.NOIMAGE.'.$randnumber);
        $datenow = date("Y-m-d");
        $listing->expired_on = date('Y-m-d H:i:s', strtotime(Config::get('constants.expirations.INITIAL'), strtotime($datenow)));
        $listing->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.CREATE');
        $log->description = 'Create Gem - '.$listing;
        $log->save();

        return redirect('/listing/'.$listing->id.'/edit')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Gem Created Successfully! Let sellers find you faster by adding more details below! ;)')
            ->with('rules',$rules);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($id);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }


        $locations = $listing->user->locations;
        if ($locations->count() == 0) {
            $locations = null;
        }

        $categories = Category::pluck('name', 'id');
        $category = Category::find($listing->category_id);
        $attributes = $category->attributes;
        /*$citieshtml = '<option selected="selected" value="">Pick a City...</option>';*/
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributelisting = AttributeListing::where([
                ['attribute_id', '=', $attribute->id],
                ['listing_id', '=', $listing->id]
                ])->get()->first();
            if($attributelisting != null){
                $attributeshtml = $attributeshtml . '<div class="col mb-3">
                <h6>'.$attribute->name.'</h6>';
                if($attribute->type == 0){
                    $attributeshtml = $attributeshtml . '<p class="card-text">'.$attributelisting->choice.'</p>';
                    $attributeshtml = $attributeshtml . '</select>';

                }else{
                    $attributeshtml = $attributeshtml . '<p class="card-text">'.$attributelisting->choice.'</p>';
                }
                $attributeshtml = $attributeshtml . '</div>';
            }
        }
        if(isset(Auth::user()->email) && Auth::user()->id != $listing->user_id){
            $listingCurrentViews = $listing->views;
            $listingCurrentViews++;
            $listing->views = $listingCurrentViews;
            $listing->save();
        }
        //Logs
        $log = new Log;
        if(isset(Auth::user()->email)){
            $log->user_id = Auth::user()->id;
        } else {
            $log->user_id = "0";
        }
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.READ');
        $log->description = 'Viewed Gem - '.$listing;
        $log->save();

        if(($listing->status != Config::get('constants.activity_status.ACTIVE'))
        && ((isset(Auth::user()->email) && Auth::user()->id != $listing->user_id && Auth::user()->isadmin == 0) || (!isset(Auth::user()->email)))  ){
            return redirect('/error');
        }else{
            $title = "Looking for ".$listing->title." | gemhead.app";
            if ($listing->description == "None") {
                $description = "Gemhead is a listing platform where people can post what they\'re looking for. We give sellers the opportunity to speak to these interested buyers, hoping to have a win-win situation for both parties.";
            } else {
                $description = "Gemhead is a listing platform where people can post what they\'re looking for. A gemhead is looking for ".$listing->title." - ".$listing->description;
            }
            $seoprimary = Config::get('constants.seo.DEFAULT.PRIMARY');
            $seoprimary['TITLE'] = $title;
            $seoprimary['DESCRIPTION'] = $description;
            $seoopengraph = Config::get('constants.seo.DEFAULT.OG');
            $seoopengraph['TITLE'] = $title;
            $seoopengraph['DESCRIPTION'] = $description;
            $seotwitter = Config::get('constants.seo.DEFAULT.TWITTER');
            $seotwitter['TITLE'] = $title;
            $seotwitter['DESCRIPTION'] = $description;
            if (substr($listing->image, 0, strlen('noimage')) !== 'noimage') {
                $image = '/storage/images/'.$listing->image;
                $seoopengraph['IMAGE'] = $image;
                $seotwitter['IMAGE'] = $image;
            }
            return view('app.listing.show')
                ->with('seoprimary', $seoprimary)
                ->with('seoopengraph', $seoopengraph)
                ->with('seotwitter', $seotwitter)
                ->with('messageCount', $this->getNumberUnreadMessages())
                ->with('listing', $listing)
                ->with('categories', $categories)
                ->with('attributeshtml', $attributeshtml)
                ->with('locations', $locations);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($id);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        $categories = Category::orderBy('subname', 'ASC')->get();
        $province = "";
        $isProvEnd = false;
        $selected = '';

        $category = Category::find($listing->category_id);
        $attributes = $category->attributes->sortByDesc('order');
        /*$citieshtml = '<option selected="selected" value="">Pick a City...</option>';*/
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributelisting = AttributeListing::where([
                ['attribute_id', '=', $attribute->id],
                ['listing_id', '=', $listing->id]
                ])->get()->first();
            $attributeshtml = $attributeshtml . '<div class="form-group">
            <label for="'.strtolower(str_replace(' ', '_', $attribute->name)).'" class="col-form-label">'.$attribute->name.'</label>';
            if($attribute->type == 0){
                $attributeshtml = $attributeshtml . '<select class="form-control" id="'.strtolower(str_replace(' ', '_', $attribute->name)).'" name="'.strtolower(str_replace(' ', '_', $attribute->name)).'">';
                $values = $attribute->values;

                $attributeshtml = $attributeshtml . '<option value="" ';
                if($attributelisting == ""){
                    $attributeshtml = $attributeshtml . 'selected="selected" ';
                }
                $attributeshtml = $attributeshtml .'>Select Option</option>';

                foreach ($values as $value) {

                    if($attributelisting != ""){
                        if($attributelisting->choice == $value->value){
                            $attributeshtml = $attributeshtml . '<option value="'.$value->value.'" ';
                            $attributeshtml = $attributeshtml . 'selected="selected" ';
                            $attributeshtml = $attributeshtml .'>'.$value->value.'</option>';
                        }else{
                            $attributeshtml = $attributeshtml . '<option value="'.$value->value.'" ';
                            $attributeshtml = $attributeshtml .'>'.$value->value.'</option>';
                        }
                    }else{
                        $attributeshtml = $attributeshtml . '<option value="'.$value->value.'" ';
                        $attributeshtml = $attributeshtml .'>'.$value->value.'</option>';
                    }


                }
                $attributeshtml = $attributeshtml . '</select>';

            }else{
                $attributelisting = AttributeListing::where([
                    ['attribute_id', '=', $attribute->id],
                    ['listing_id', '=', $listing->id]
                    ])->get()->first();
                if($attributelisting == null){
                    $attributeshtml = $attributeshtml . '<input class="form-control" name="'.strtolower(str_replace(' ', '_', $attribute->name)).'" type="text"  id="'.strtolower(str_replace(' ', '_', $attribute->name)).'"></input>';               
                }else{
                    $attributeshtml = $attributeshtml . '<input class="form-control" name="'.strtolower(str_replace(' ', '_', $attribute->name)).'" type="text" value="'.$attributelisting->choice.'" id="'.strtolower(str_replace(' ', '_', $attribute->name)).'"></input>';               
                }
            }
            $attributeshtml = $attributeshtml . '</div>';
        }

        $conditions = Config::get('constants.conditions');

        $modals = [];

        $modalActivate["id"] = "modalActivateListing";
        $modalActivate["form"] = "modalActivateListingForm";
        $modalActivate["primaryBtnId"] = "modalActivateListingBtn";
        $modalActivate["title"] = "Activate Gem";
        $modalActivate["body"] = "Do you wish to Activate this Gem?";
        $modalActivate["primaryBtn"] = "Activate";
        $modalActivate["closeBtn"] = "Cancel";
        array_push($modals, $modalActivate);

        $modalDeactivate["id"] = "modalDeactivateListing";
        $modalDeactivate["form"] = "modalDeactivateListingForm";
        $modalDeactivate["primaryBtnId"] = "modalDeactivateListingBtn";
        $modalDeactivate["title"] = "Deactivate Gem";
        $modalDeactivate["body"] = "Do you wish to Deactivate this Gem?";
        $modalDeactivate["primaryBtn"] = "Deactivate";
        $modalDeactivate["closeBtn"] = "Cancel";
        array_push($modals, $modalDeactivate);

        $modalDelete["id"] = "modalDeleteListing";
        $modalDelete["form"] = "modalDeleteListingForm";
        $modalDelete["primaryBtnId"] = "modalDeleteListingBtn";
        $modalDelete["title"] = "Delete Gem";
        $modalDelete["body"] = "Do you wish to Delete this Gem?";
        $modalDelete["primaryBtn"] = "Delete";
        $modalDelete["closeBtn"] = "Cancel";
        array_push($modals, $modalDelete);

        $modalUpdateImage["id"] = "modalUpdateImageListing";
        $modalUpdateImage["form"] = "modalUpdateImageForm";
        $modalUpdateImage["primaryBtnId"] = "modalUpdateImageBtn";
        $modalUpdateImage["title"] = "Update Image";
        $modalUpdateImage["body"] = "Make sure to click 'Save Change' button to update your image.";
        $modalUpdateImage["primaryBtn"] = "OK";
        $modalUpdateImage["closeBtn"] = "";
        array_push($modals, $modalUpdateImage);


        if(auth()->user()->id !==$listing->user_id){
            return redirect('/listing')->with('error','Unauthorized Page');
        }

        return view('app.listing.edit')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('listing', $listing)
            ->with('categories', $categories)
            ->with('attributeshtml', $attributeshtml)
            ->with('conditions', $conditions)
            ->with('modals', $modals);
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
        $rules = [
            'title' => 'required',
            'condition' => 'required',
            'budget' => 'required',
            'category' => 'required',
            'image' => 'image|nullable',
        ];
        if($request->input('category') != ""){
            $category = Category::find($request->input('category'));
            $attributesValidate = $category->attributes;
            foreach ($attributesValidate as $attribute) {
                $newAttName = strtolower(str_replace(' ', '_', $attribute->name));
                if($request->input($newAttName) != null){
                    if($attribute->type == Config::get('constants.attribute_types.NUMERIC')){
                        $rules[$newAttName] = ['numeric'];

                    }else if($attribute->type == Config::get('constants.attribute_types.TEXT')){
                        $rules[$newAttName] = ['alpha_num'];
                    }
                }
            }
        }
        $this->validate($request, $rules);

        // $location = Location::where([
        //     ['country', '=', $request->input('country')],
        //     ['city', '=', $request->input('city')]
        //     ])->first();
        $location = Location::find($request->input('city'));

        //Handle File Upload
        if($request->hasFile('image')){
            //Get FileName
            $filenameWithExt = $request->file('image')->getClientOriginalName();
            //Get just filename
            $filename = str_replace(' ', '_', pathinfo($filenameWithExt, PATHINFO_FILENAME));
            //Get just ext
            $extension = $request->file('image')->getClientOriginalExtension();

            $fileNameToStore = 'gem_'.$filename.'_'.time().'.'.$extension;
            //File Upload
            $maxwidth = Config::get('constants.dimension_image.MAX_WIDTH');
            $maxheight = Config::get('constants.dimension_image.MAX_HEIGHT');
            $image = Image::make($request->file('image')->getRealPath());
            $image->height() > $image->width() ? $maxwidth=null : $maxheight=null;
            $image->resize($maxwidth, $maxheight, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            $image->save(public_path('storage/images/' .$fileNameToStore));
            // $path = $request->file('image')->storeAs('public/images',$fileNameToStore);
        }

        //Update new Listing
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($id);
        $listing_old = clone $listing;
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        $listing->user_id = Auth::user()->id;
        $listing->category_id = $request->input('category');
        $listing->title = $request->input('title');
        $listing->condition = $request->input('condition');
        $listing->budget = $request->input('budget');
        $description = trim($request->input('description')," ");
        $description == "" ? $description = 'None' : $request->input('description');
        $listing->description = $request->input('description');
        if($request->hasFile('image')){
            if(substr($listing->image, 0, strlen('noimage')) !== 'noimage'){
                //Delete Image
                Storage::delete('public/images/'.$listing->image);
            }
            $listing->image = $fileNameToStore;
        }
        $listing->save();


        //Update new Attribute Listing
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
            if($request->input(strtolower(str_replace(' ', '_', $attribute->name))) != null){
                $attributelisting->choice = $request->input(strtolower(str_replace(' ', '_', $attribute->name)));
                $attributelisting->save();
            }


        }

        //Logs
        $log = new Log;
        if(isset(Auth::user()->email)){
            $log->user_id = Auth::user()->id;
        } else {
            $log->user_id = "0";
        }
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.UPDATE');
        $log->description = 'Update Gem - FROM: '.$listing_old.' TO: '.$listing;
        $log->save();

        return redirect('/listing/'.$id)
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Gem Updated');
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

        if(substr($listing->image, 0, strlen('noimage')) !== 'noimage'){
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

        return redirect('/listing')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Listing Deleted');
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
    public function getProvincesCities(){
        $country = Route::input('country');
        $locations = Location::where('country', '=', $country)->
            orderBy('province', 'ASC')->
            orderBy('city', 'ASC')->
            get();
        $provinces = Location::groupBy('province')->where('country', '=', $country)->pluck('province');
        return view('app.listing.ajax.locationselect')
            ->with('provinces', $provinces)
            ->with('locations', $locations);
        //return response()->json(array('provincescities'=> $provinceshtml), 200);
    }
    public function getCategories(){
        $categoryID = Route::input('category');
        $category = Category::find($categoryID);
        $attributes = $category->attributes->sortByDesc('order');
        /*$citieshtml = '<option selected="selected" value="">Pick a City...</option>';*/
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributeshtml = $attributeshtml . '<div class="form-group">
            <label for="'.strtolower(str_replace(' ', '_', $attribute->name)).'" class="col-form-label">'.$attribute->name.'</label>';
            if($attribute->type == 0){
                $attributeshtml = $attributeshtml . '<select class="form-control" id="'.strtolower(str_replace(' ', '_', $attribute->name)).'" name="'.strtolower(str_replace(' ', '_', $attribute->name)).'">
                <option selected="selected" value="">Pick a '.$attribute->name.'...</option>';
                $values = $attribute->values;
                foreach ($values as $value) {
                    $attributeshtml = $attributeshtml . '<option value="'.$value->value.'">'.$value->value.'</option>';
                }
                $attributeshtml = $attributeshtml . '</select>';
            }else{
                $attributeshtml = $attributeshtml . '<input class="form-control" name="'.strtolower(str_replace(' ', '_', $attribute->name)).'" type="text" id="'.strtolower(str_replace(' ', '_', $attribute->name)).'"></input>';               
            }
            $attributeshtml = $attributeshtml . '</div>';
        }
        return response()->json(array('attributes'=> $attributeshtml), 200);
    }
    public function removeImage(){
        $lid = Route::input('lid');
        $listing = Listing::find($lid);
        if(substr($listing->image, 0, strlen('noimage')) !== 'noimage'){
            //Delete Image
            Storage::delete('public/images/'.$listing->image);
        }
        $randnumber = rand(0,4);
        $listing->image = Config::get('constants.placeholder.NOIMAGE.'.$randnumber);
        $listing->save();

        return redirect('/listing/'.$lid.'/edit')->with('success','Image Deleted');
    }
    public function activate(){
        $lid = Route::input('lid');
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($lid);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        if(Auth::id() != $listing->user_id){
            return redirect('/listing')->with('error','Unauthorized Page');
        }
        $listing->status = Config::get('constants.activity_status.ACTIVE');
        $listing->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.ACTIVATE');
        $log->description = 'Activate Gem - '.$listing;
        $log->save();

        return redirect('/listing')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Listing Activated');
    }
    public function deactivate(){
        $lid = Route::input('lid');
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($lid);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        if(Auth::id() != $listing->user_id){
            return redirect('/listing')->with('error','Unauthorized Page');
        }
        $listing->status = Config::get('constants.activity_status.INACTIVE');
        $listing->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.DEACTIVATE');
        $log->description = 'Deactivate Gem - '.$listing;
        $log->save();

        return redirect('/listing')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Listing Deactivated');
    }
    public function delete(){
        $lid = Route::input('lid');
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($lid);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        if(Auth::id() != $listing->user_id){
            return redirect('/listing')->with('error','Unauthorized Page');
        }
        $listing->status = Config::get('constants.activity_status.DELETED');
        $listing->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.DELETE');
        $log->description = 'Delete Gem - '.$listing;
        $log->save();

        return redirect('/listing')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Listing Deleted');
    }
    public function activateAdmin(){
        $lid = Route::input('lid');
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($lid);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        if(Auth::user()->isadmin == 0){
            return redirect('/listing')->with('error','Unauthorized Page');
        }
        $listing->status = Config::get('constants.activity_status.ACTIVE');
        $listing->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.ACTIVATE');
        $log->description = 'Activate Gem (Admin) - '.$listing;
        $log->save();

        return redirect('/listing/'.$lid)
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Listing Activated');
    }
    public function deactivateAdmin(){
        $lid = Route::input('lid');
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($lid);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        if(Auth::user()->isadmin == 0){
            return redirect('/listing')->with('error','Unauthorized Page');
        }
        $listing->status = Config::get('constants.activity_status.INACTIVE');
        $listing->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.DEACTIVATE');
        $log->description = 'Deactivate Gem (Admin) - '.$listing;
        $log->save();

        return redirect('/listing/'.$lid)
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Listing Deactivated');
    }
    public function deleteAdmin(){
        $lid = Route::input('lid');
        $listing = Listing::where('status', '!=', Config::get('constants.activity_status.DELETED'))->find($lid);
        if(empty($listing) == 1){
            return redirect('/listing')->with('error','No Gem Found.');
        }
        if(Auth::user()->isadmin == 0){
            return redirect('/listing')->with('error','Unauthorized Page');
        }
        $listing->status = Config::get('constants.activity_status.DELETED');
        $listing->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.LISTING');
        $log->action = Config::get('constants.action.DELETE');
        $log->description = 'Delete Gem (Admin) - '.$listing;
        $log->save();

        return redirect('/listing/'.$lid)
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success','Listing Deleted');
    }
}
