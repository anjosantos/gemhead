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
        
        if($messagesReceived->count() > 0){
            $users = User::whereIn('id', $messagesReceived)
                ->orderByRaw("field(id,{$placeholders})", $messagesReceived)->get();
            
            //Add users unseen count
            foreach($users as $user){
                $newMessagesCount = Message::where([['user_id', '=', $user->id],['r_user_id', '=', $userId],['seen', '=', 0]])->get()->count();
                $user['count'] = $newMessagesCount;
            }
        }else{
            $users = [];
        }
        
        $messagesFromGuests = Message::where([['user_id','=',0],['r_user_id','=',Auth::user()->id]])->latest()->get();
        foreach($messagesFromGuests as $message){
            $message->seen = true;
            $message->save();
        }

        return view('app.message.index')
            ->with('messagesFromGuests', $messagesFromGuests)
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
            $message->contact = "";
        }else{
            //Guest
            $message->user_id = 0;
            $message->contact = $request->input('contactinfo');
        }
        $message->seen = false;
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
        $userId = Auth::user()->id;
        $rid = Route::input('rid');
        $lid = Route::input('lid');
        $listing = Listing::find($lid);

        //Add Click Numbers
        $listingCurrentClicks = $listing->clicks;
        $listingCurrentClicks++;
        $listing->clicks = $listingCurrentClicks;
        $listing->save();

        $messagesSent = Message::where([['user_id', '=', $userId],['r_user_id', '=', $rid]])->oldest()->get();
        $messagesReceived = Message::where([['user_id', '=', $rid],['r_user_id', '=', $userId]])->oldest()->get()->union($messagesSent);
        if($messagesReceived->count() > 0){
            return redirect('/message/conversation/'.$rid);
        }

        return view('app.message.create')->with('rid', $rid)->with('isguest', false);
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

        $isguest = true;
        if(isset(Auth::user()->email)){
            $isguest = false;
        }

        return view('app.message.create')->with('rid', $rid)->with('isguest', $isguest);
    }
    public function conversation(){
        $userId = Auth::user()->id;
        $rid = Route::input('rid');
        $userTest = User::find($rid);
        if($rid == $userId || $userTest == null){
            return redirect('/message')->with('error', 'Page Unauthorized');
        }
        $messages = Message::where([['user_id', '=', $userId],['r_user_id', '=', $rid]])->orWhere([['user_id', '=', $rid],['r_user_id', '=', $userId]])->oldest()->get();
        $messagesForYou = Message::where([['user_id', '=', $rid],['r_user_id', '=', $userId],['seen', '=', 0]])->get();
        foreach($messagesForYou as $message){
            $message->seen = true;
            $message->save();
        }
        $receiver = User::find($rid);

        return view('app.message.conversation')
            ->with('receiver', $receiver)
            ->with('messages', $messages);
    }
    public function getMessages(){
        $rid = Route::input('rid'); //This is your chatfriend
        $receiver = User::find($rid);
        $userId = Auth::user()->id;
        $messagesForYou = Message::where([['user_id', '=', $rid],['r_user_id', '=', $userId],['seen', '=', 0]])->get();
        $htmlNewMessages = "";
        foreach($messagesForYou as $message){

            //message html first bread
            $htmlNewMessages = $htmlNewMessages.'<div class="card">';
            $htmlNewMessages = $htmlNewMessages.'<div class="card-body bg-info">';
            
            //message html burger
            $htmlNewMessages = $htmlNewMessages.'<p class="lead">'.$message->message.'</p>';

            //message html bottom bread
            $htmlNewMessages = $htmlNewMessages.'</div></div>';            

            $message->seen = true;
            $message->save();
        }
        return response()->json(array('newmessages'=> $htmlNewMessages), 200);

    }
    public function getMessagesCount(){
        $uid = Route::input('uid'); //This is your chatfriend
        $userId = Auth::user()->id;
        $newMessagesCount = Message::where([['user_id', '=', $uid],['r_user_id', '=', $userId],['seen', '=', 0]])->get()->count();
        
        return response()->json(array('count'=> $newMessagesCount), 200);

    }
    public function getMessagesCards(){
        $userId = Auth::user()->id;
        $messagesReceived = Message::select('user_id as user_id', 'created_at')
                        ->groupBy('user_id', 'created_at' )
                        ->where([
                            ['r_user_id', '=', $userId],
                            ['seen', '=', 0]])->oldest()
                        ->get()->sortByDesc('created_at')->pluck('user_id');
        $placeholders = implode(',',array_fill(0, count($messagesReceived), '?'));
        
        if($messagesReceived->count() > 0){
            $cards = User::whereIn('id', $messagesReceived)
                ->orderByRaw("field(id,{$placeholders})", $messagesReceived)->get();
            
            //Add users unseen count
            foreach($cards as $card){
                $newMessagesCount = Message::where([['user_id', '=', $card->id],['r_user_id', '=', $userId],['seen', '=', 0]])->get()->count();
                $card['count'] = $newMessagesCount;
            }
        }else{
            $cards = [];
        }
        
        return response()->json(array('cards'=> $cards), 200);
    }
    public function getMessagesGuest(){
        $userId = Auth::user()->id;
        $messagesForYou = Message::where([['user_id', '=', 0],['r_user_id', '=', $userId],['seen', '=', 0]])->latest()->get();
        $htmlNewMessages = "";
        foreach($messagesForYou as $message){

            //message html first bread
            $htmlNewMessages = $htmlNewMessages.'<div class="card">';
            $htmlNewMessages = $htmlNewMessages.'<div class="card-body">';
            
            //message html burger
            $htmlNewMessages = $htmlNewMessages.'<h4 class="card-title">'.$message->contact.'</h4>';
            $htmlNewMessages = $htmlNewMessages.'<p class="card-text lead">'.$message->message.'</p>';

            //message html bottom bread
            $htmlNewMessages = $htmlNewMessages.'</div></div>';            

            $message->seen = true;
            $message->save();
        }
        return response()->json(array('newmessages'=> $htmlNewMessages), 200);

    }
}
