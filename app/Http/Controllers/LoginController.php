<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Log;
use Auth;
use Config;
use App\Http\Traits\AppUtil;

class LoginController extends Controller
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
    function checkLogin(Request $request){
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|alphaNum|min:3'
        ]);    

        $user_data = array(
            'email' => $request->get('email'),
            'password' => $request->get('password')
        );

        $remember_me = $request->has('remember') ? true : false;

        if(Auth::attempt($user_data, $remember_me)){
            return redirect('/login/successlogin');
        }else{
            return back()->with('error','Wrong Login Credentials');
        }
    }

    function successLogin(){
        return redirect('/listing')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
    }

    function logout(){
        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.NONE');
        $log->action = Config::get('constants.action.LOGOUT');
        $log->description = 'User Logged out - '.Auth::user();
        $log->save();

        Auth::logout();
        return redirect('login');
    }
}
