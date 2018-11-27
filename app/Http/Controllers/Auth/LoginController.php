<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Log;
use Auth;
use Config;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('auth.login')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'));
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/listing/all';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    /**
     * Handle an authentication attempt.
     *
     * @param  \Illuminate\Http\Request $request
     *
     * @return Response
     */
    protected function authenticated( Request $request, $user ) {

        if($user->verified){
            //Logs
            $log = new Log;
            $log->user_id = $user->id;
            $log->table = Config::get('constants.table.NONE');
            $log->action = Config::get('constants.action.LOGIN');
            $log->description = 'User Logged in - '.$user;
            $log->save();

             return redirect()->intended($this->redirectPath()); 
        }
    
        $this->guard()->logout();
    
        $request->session()->flush();
    
        $request->session()->regenerate();
    
        return redirect()->back()
                        ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                        ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                        ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))
                         ->withInput($request->except('password'))
                         ->withError('Please activate your account.');
    }
}
