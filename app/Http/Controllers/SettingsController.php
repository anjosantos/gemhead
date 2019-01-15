<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Traits\AppUtil;
use App\Log;
use App\Location;
use Auth;
use Config;
use DB;

class SettingsController extends Controller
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
        $user = Auth::user();
        
        $modals = [];
        $modalUpdateEmail["id"] = "modalUpdateEmail";
        $modalUpdateEmail["form"] = "modalUpdateEmailForm";
        $modalUpdateEmail["primaryBtnId"] = "modalUpdateEmailBtn";
        $modalUpdateEmail["title"] = "Update Email";
        $modalUpdateEmail["body"] = "Are you sure you want to update your email? Updating this would not let your existing email to be used when logging in. Then you will need to confirm your account with the new email.";
        $modalUpdateEmail["primaryBtn"] = "Confirm";
        $modalUpdateEmail["closeBtn"] = "Cancel";
        array_push($modals, $modalUpdateEmail);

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

        $locations = $user->locations()->get();

        $currentLocations = '';
        foreach ($locations as $location) {
            if ($currentLocations == '') {
                $currentLocations = $location->id;
            } else {
                $currentLocations = $currentLocations.','.$location->id;
            }
        }

        return view('app.settings.index')
            ->with('alllocationsHtml', $alllocationsHtml)  
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('user', $user)
            ->with('currentLocations', $currentLocations)
            ->with('modals', $modals);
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getChangePassword(){
        $user = Auth::user();
        return view('app.settings.changepassword')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('user', $user);
    }
    
    /**
     * Update the specified resource password in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updatePassword(Request $request)
    {
        $this->validate($request, [
            'oldpassword' => 'required',
            'newpassword' => 'required',
            'confirmpassword' => 'required'
        ]);
        $user = Auth::user();
        // if($user->password != Hash::make($request->input('oldpassword'))){
        if(Hash::check($request->input('oldpassword'), $user->password)){
            $user->password = Hash::make($request->input('newpassword'));
            
            //Logs
            $log = new Log;
            $log->user_id = Auth::user()->id;
            $log->table = Config::get('constants.table.USER');
            $log->action = Config::get('constants.action.UPDATE');
            $log->description = 'Update User Password';
            $log->save();   
            
            $user->save();
            return redirect('/settings')
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
                ->with('messageCount', $this->getNumberUnreadMessages())
                ->with('user', $user)
                ->with('success', 'Successfully changed password');
        }else{
            return redirect('/settings/changepassword')
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
                ->with('messageCount', $this->getNumberUnreadMessages())
                ->with('error', 'Wrong Old Password');
        }
    }
}
