<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Message;
use App\User;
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
        $this->middleware('auth');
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
        
        return view('app.message.index')
            ->with('messages', $messagesReceived)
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
        $message->user_id = Auth::user()->id;
        $message->r_user_id = $request->input('rid');
        $message->message = $request->input('message');
        $message->save();

        return redirect('/message/conversation/'.$request->input('rid'));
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
