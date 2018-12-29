<?php

namespace App\Http\Controllers;

use App\Http\Traits\AppUtil;
use Illuminate\Http\Request;
use Config;
use App\Listing;
use App\User;

class PagesController extends Controller
{
    use AppUtil;
    public function __construct()
    {
        $this->middleware('testauth')->except('getTestAuth', 'authenticateTestAuth');
    }

    public function getLanding(){
        $listings = new Listing;
        $listings = $listings->where('status', Config::get('constants.activity_status.ACTIVE'));
        $listings = $listings->orderBy('created_at', 'desc')->get();
        return view('landing')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())    
            ->with('listings', $listings);
    }
    public function getHowitworks(){
        return view('misc.howitworks')
            ->with('seoprimary', Config::get('constants.seo.HOWITWORKS.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.HOWITWORKS.OG'))  
            ->with('seotwitter', Config::get('constants.seo.HOWITWORKS.TWITTER'))      
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getAbout(){
        return view('misc.about')
            ->with('seoprimary', Config::get('constants.seo.ABOUT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.ABOUT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.ABOUT.TWITTER'))      
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getHome(){
        return view('app.listing.all')
            ->with('seoprimary', Config::get('constants.seo.ALLGEMS.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.ALLGEMS.OG'))  
            ->with('seotwitter', Config::get('constants.seo.ALLGEMS.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getLogin(){
        return view('login')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getRegister(){
        return view('register')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getTerms(){
        return view('misc.terms')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getDataprivacy(){
        return view('misc.dataprivacy')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getRandom(){
        $users = User::where([['verified', '=', 1]
                            ,['id', '>', 5]])->inRandomOrder()->get();
        return view('misc.random')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('users', $users);
    }
    public function getLocation(){
        return view('app.location')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getError(){
        return view('errors.error')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function getTestAuth(){
        return view('testauth')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }
    public function authenticateTestAuth(Request $request){
        $rules = [
            'password' => 'required',
        ];
        $this->validate($request, $rules);
        $password_to_website = Config::get('constants.password.ALPHA');
        $password = request('password');

        if ($password && $password === $password_to_website) {
            session(['auth_test_password' => true]);
            $listings = new Listing;
            $listings = $listings->where('status', Config::get('constants.activity_status.ACTIVE'));
            $listings = $listings->orderBy('created_at', 'desc')->get();
            return view('landing')
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
                ->with('messageCount', $this->getNumberUnreadMessages())    
                ->with('listings', $listings);
        } else {
            return $this->getTestAuth()->with('errortestauth','Wrong Alpha Testing Password');
        }
    }
}
