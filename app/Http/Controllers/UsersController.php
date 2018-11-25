<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\SendVerificationEmail;
use App\Http\Traits\AppUtil;
use App\User;
use App\Log;
use Hash;
use Auth;
use Config;


class UsersController extends Controller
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
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $user = new User;
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->isadmin = false;
        $user->password = Hash::make($request->input('password'));
        $user->save();
        return redirect('/login')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages());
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
        $this->validate($request, [
            'name' => 'required',
            'number' => 'required',
        ]);

        $user = User::find($id);
        $user_old = clone $user;
        $user->name = $request->input('name');
        $user->number = $request->input('number');
        $user->save();

        //Logs
        $log = new Log;
        $log->user_id = Auth::user()->id;
        $log->table = Config::get('constants.table.USER');
        $log->action = Config::get('constants.action.UPDATE');
        $log->description = 'Update User - FROM: '.$user_old.' TO: '.$user;
        $log->save();   

        return redirect()->route('settings.index')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('success', 'Name Updated');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateEmail(Request $request, $id)
    {
        $this->validate($request, [
            'email' => 'required|email'
        ]);
        
        $user = User::find($id);
        $ifExisting = User::where('email', '=', $request->input('email'))->first();
        if($user->email != $request->input('email') && $ifExisting == null){
            $user->updateemail = $request->input('email');
            $user->email_token = base64_encode($request->input('email'));
            $user->save();

             //Logs
             $log = new Log;
             $log->user_id = Auth::user()->id;
             $log->table = Config::get('constants.table.USER');
             $log->action = Config::get('constants.action.REQUEST');
             $log->description = 'Update Email Request - FROM: '.$user->email.' TO: '.$request->input('email');
             $log->save();   

            dispatch(new SendVerificationEmail($user));

            // Auth::logout();
            return redirect()->route('settings.index')
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
                ->with('messageCount', $this->getNumberUnreadMessages());
        }else{
            return redirect()->route('settings.index')
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
                ->with('messageCount', $this->getNumberUnreadMessages())
                ->with('error', 'Error with entered email.');
        }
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
}
