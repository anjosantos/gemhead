<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\SendVerificationEmail;
use App\User;
use Hash;
use Auth;


class UsersController extends Controller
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
        return redirect('/login');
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
        $user->name = $request->input('name');
        $user->number = $request->input('number');
        $user->updateemail = '';
        $user->save();

        return redirect()->route('settings.index')->with('success', 'Name Updated');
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

            dispatch(new SendVerificationEmail($user));

            // Auth::logout();
            return redirect()->route('settings.index');
        }else{
            return redirect()->route('settings.index')->with('error', 'Error with entered email.');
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
