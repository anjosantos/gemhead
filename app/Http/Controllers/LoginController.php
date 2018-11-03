<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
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
        return redirect('/listing/all');
    }

    function logout(){
        Auth::logout();
        return redirect('login');
    }
}
