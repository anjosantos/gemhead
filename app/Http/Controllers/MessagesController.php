<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Message;
use App\User;
use App\Listing;
use Auth;

class MessagesController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('sendMessageFromGuest', 'store');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $userId = Auth::user()->id;
        $messagesSent = Message::select('r_user_id as user_id', 'created_at')->groupBy('r_user_id', 'created_at')->where('user_id', '=', $userId)->oldest()->get();
        $messagesReceived = Message::select('user_id as user_id', 'created_at')->groupBy('user_id', 'created_at' )->where('r_user_id', '=', $userId)->oldest()->get()->union($messagesSent)->sortByDesc('created_at')->pluck('user_id');
        $placeholders = implode(',',array_fill(0, count($messagesReceived), '?'));
        
        $users = User::whereIn('id', $messagesReceived)
            ->orderByRaw("field(id,{$placeholders})", $messagesReceived)->get();
        
        $messagesFromGuests = Message::where([['user_id','=',0],['r_user_id','=',Auth::user()->id]])->latest()->get();
        $messagesFromGuestsCount = $messagesFromGuests->count();

        return view('app.message.index')
            ->with('messagesFromGuests', $messagesFromGuests)
            ->with('messagesFromGuestsCount', $messagesFromGuestsCount)
            ->with('users', $users);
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
        $this->validate($request, [
            'message' => 'required'
        ]);

        //Create new Category
        $message = new Message;
        if(isset(Auth::user()->email)){
            $message->user_id = Auth::user()->id;
        }else{
            //Guest
            $message->user_id = 0;
        }
        $message->r_user_id = $request->input('rid');
        $message->message = $request->input('message');
        $message->save();

        if(isset(Auth::user()->email)){
            return redirect('/message/conversation/'.$request->input('rid'));
        }else{
            //Guest
            return redirect('/')->with('success', 'Message Sent');
        }
        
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

    public function sendMessage(){
        $rid = Route::input('rid');
        $lid = Route::input('lid');
        $listing = Listing::find($lid);

        //Add Click Numbers
        $listingCurrentClicks = $listing->clicks;
        $listingCurrentClicks++;
        $listing->clicks = $listingCurrentClicks;
        $listing->save();

        return view('app.message.create')->with('rid', $rid);
    }
    public function sendMessageFromGuest(){
        $rid = Route::input('rid');
        $lid = Route::input('lid');
        $listing = Listing::find($lid);

        //Add Click Numbers
        $listingCurrentClicks = $listing->clicks;
        $listingCurrentClicks++;
        $listing->clicks = $listingCurrentClicks;
        $listing->save();

        return view('app.message.create')->with('rid', $rid);
    }
    public function conversation(){
        $userId = Auth::user()->id;
        $rid = Route::input('rid');
        $messages = Message::where([['user_id', '=', $userId],['r_user_id', '=', $rid]])->orWhere([['user_id', '=', $rid],['r_user_id', '=', $userId]])->oldest()->get();
        $receiver = User::find($rid);

        return view('app.message.conversation')
            ->with('receiver', $receiver)
            ->with('messages', $messages);
    }
}
