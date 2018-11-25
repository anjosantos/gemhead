<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Traits\AppUtil;
use App\Message;
use App\Conversation;
use App\User;
use App\Listing;
use App\Category;
use App\Log;
use App\AttributeListing;
use Auth;
use DB;
use Config;

class MessagesController extends Controller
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

        // $conversations = Conversation::where([['user_id', '=', $userId],['r_user_id', '<>', 0]]);
        // $conversations2 = Conversation::where([['user_id', '<>', 0],['r_user_id', '=', $userId]])->union($conversations)->orderBy('updated_at', 'desc')->get();

        $messages = DB::table('messages')
            ->select(DB::raw('conversation_id, ifnull((count(*)-sum(seen))/(count(*)-sum(seen)),0) as diff'))
            ->where('r_user_id', '=', $userId)
            ->groupBy('conversation_id');
        $conversations = DB::table('conversations')->leftJoinSub($messages, 'messages', function($join){
            $join->on('messages.conversation_id', '=', 'conversations.id');
        })
        ->where([['user_id', '=', $userId],['r_user_id', '<>', 0]])
        ->orWhere([['user_id', '<>', 0],['r_user_id', '=', $userId]])
        ->orderBy('diff', 'desc')
        ->orderBy('updated_at','desc')
        ->get();


        if($conversations->count() > 0){
            
            
            $convos = $conversations;
            foreach($convos as $convo){
                $newMessagesCount = Message::where([['r_user_id', '=', $userId],['conversation_id', '=', $convo->id],['seen', '=', 0]])->get()->count();
                $convo->count = $newMessagesCount;
                if($convo->user_id == $userId){
                    $listener = User::find($convo->r_user_id);//$convo->user2;
                }else{
                    $listener = User::find($convo->user_id);//$convo->user;
                }
                $convo->listener = $listener;
                $convo->listing = Listing::find($convo->listing_id);
            }
        }else{
            $convos = [];
        }
        
        $messagesFromGuests = Message::where([['user_id','=',0],['r_user_id','=',Auth::user()->id]])->latest()->get();
        if($messagesFromGuests->count() > 0){
            foreach($messagesFromGuests as $message){
                $convo = Conversation::find($message->conversation_id);
                $message->seen = true;
                $message->save();
                // $message["convo"] = $convo;
                
                $message["listing"] = Listing::find($convo->listing_id);
            }
        }else{
            $messagesFromGuests = [];
        }

        return view('app.message.index')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('messagesFromGuests', $messagesFromGuests)
            ->with('convos', $convos);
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
        $lid = $request->input('lid');
        $rid = $request->input('rid');
        
        $message = new Message;
        if(isset(Auth::user()->email)){
            $user_id = Auth::user()->id;
            $message->contact = "";
            $conversations = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $user_id],['r_user_id', '=', $rid]])->get();
            $conversations2 = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $rid],['r_user_id', '=', $user_id]])->get()->union($conversations);
            if($conversations2->count() == 0){
                $conversation = new Conversation;
                $conversation->listing_id = $lid;
                $conversation->user_id = $user_id;
                $conversation->r_user_id = $rid;
                $conversation->save();

                //Logs
                $log_convo = new Log;
                $log_convo->user_id = $user_id;
                $log_convo->table = Config::get('constants.table.CONVERSATION');
                $log_convo->action = Config::get('constants.action.CREATE');
                $log_convo->description = 'Create Conversation - '.$conversation;
                $log_convo->save();

            }else{
                $conversation = $conversations2->first();
                $conversation->touch();
            }
        }else{
            $user_id = 0;
            $message->contact = $request->input('contactinfo');
            
            //Guest
            $conversation = new Conversation;
            $conversation->listing_id = $lid;
            $conversation->user_id = $user_id;
            $conversation->r_user_id = $rid;
            $conversation->save();

            //Logs
            $log_convo = new Log;
            $log_convo->user_id = $user_id;
            $log_convo->table = Config::get('constants.table.CONVERSATION');
            $log_convo->action = Config::get('constants.action.CREATE');
            $log_convo->description = 'Create Conversation - '.$conversation;
            $log_convo->save();
            
        }
        //Create new Message
        $message->conversation_id = $conversation->id;
        $message->user_id = $user_id;
        $message->seen = false;
        $message->r_user_id = $rid;
        $message->message = $request->input('message');
        $message->save();
        
        //Logs
        
        $log_message = new Log;
        $log_message->user_id = $user_id;
        $log_message->table = Config::get('constants.table.MESSAGE');
        $log_message->action = Config::get('constants.action.CREATE');
        $log_message->description = 'Create Message - '.$message;
        $log_message->save();

        if(isset(Auth::user()->email)){
            return redirect('/message/conversation/'.$rid.'/'.$lid)
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
                ->with('messageCount', $this->getNumberUnreadMessages());
            }else{
                //Guest
                return redirect('/listing/'.$lid)
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
                ->with('messageCount', $this->getNumberUnreadMessages())
                ->with('success', 'Message Sent');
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

        $conversations = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $userId],['r_user_id', '=', $rid]])->get();
        $conversations2 = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $rid],['r_user_id', '=', $userId]])->get()->union($conversations);
        if($conversations2->count() > 0){
            $conversation = $conversations2->first();
            $messagesSent = Message::where([['user_id', '=', $userId],['r_user_id', '=', $rid],['conversation_id', '=', $conversation->id]])->oldest()->get();
            $messagesReceived = Message::where([['user_id', '=', $rid],['r_user_id', '=', $userId],['conversation_id', '=', $conversation->id]])->oldest()->get()->union($messagesSent);
            if($messagesReceived->count() > 0){
                return redirect('/message/conversation/'.$rid.'/'.$lid);
            }
        }

        $category = Category::find($listing->category_id);
        $attributes = $category->attributes;
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributelisting = AttributeListing::where([
                ['attribute_id', '=', $attribute->id],
                ['listing_id', '=', $listing->id]
                ])->get()->first();
            if($attributelisting != null){
                $attributeshtml = $attributeshtml . '<div class="col mb-3">
                <h6>'.$attribute->name.'</h6>';
                if($attribute->type == 0){
                    $attributeshtml = $attributeshtml . '<p class="card-text">'.$attribute->name.'</p>';
                    
                    $attributeshtml = $attributeshtml . '</select>';
                
                }else{
                    $attributeshtml = $attributeshtml . '<p class="card-text">'.$attribute->name.'</p>';               
                }
                $attributeshtml = $attributeshtml . '</div>';
            }
        }


        return view('app.message.create')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())    
            ->with('rid', $rid)
            ->with('lid', $lid)
            ->with('isguest', false)
            ->with('listing', $listing)
            ->with('categories', $category)
            ->with('attributeshtml', $attributeshtml);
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

        $category = Category::find($listing->category_id);
        $attributes = $category->attributes;
        $attributeshtml = '';
        foreach ($attributes as $attribute) {
            $attributelisting = AttributeListing::where([
                ['attribute_id', '=', $attribute->id],
                ['listing_id', '=', $listing->id]
                ])->get()->first();
            if($attributelisting != null){
                $attributeshtml = $attributeshtml . '<div class="col mb-3">
                <h6>'.$attribute->name.'</h6>';
                if($attribute->type == 0){
                    $attributeshtml = $attributeshtml . '<p class="card-text">'.$attribute->name.'</p>';
                    
                    $attributeshtml = $attributeshtml . '</select>';
                
                }else{
                    $attributeshtml = $attributeshtml . '<p class="card-text">'.$attribute->name.'</p>';               
                }
                $attributeshtml = $attributeshtml . '</div>';
            }
        }

        return view('app.message.create')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('rid', $rid)
            ->with('lid', $lid)
            ->with('isguest', $isguest)
            ->with('listing', $listing)
            ->with('categories', $category)
            ->with('attributeshtml', $attributeshtml);
    }
    public function conversation(){
        $userId = Auth::user()->id;
        $rid = Route::input('rid');
        $lid = Route::input('lid');
        $userTest = User::find($rid);
        if($rid == $userId || $userTest == null){
            return redirect('/message')->with('error', 'Page Unauthorized');
        }
        $conversations = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $userId],['r_user_id', '=', $rid]])->get();
        $conversations2 = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $rid],['r_user_id', '=', $userId]])->get()->union($conversations);
        if($conversations2->count() > 0){
            $conversation = $conversations2->first();
        }


        $messages = Message::where([['user_id', '=', $userId],['r_user_id', '=', $rid],['conversation_id', '=', $conversation->id]])->orWhere([['user_id', '=', $rid],['r_user_id', '=', $userId],['conversation_id', '=', $conversation->id]])->oldest()->get();
        $messagesForYou = Message::where([['user_id', '=', $rid],['r_user_id', '=', $userId],['conversation_id', '=', $conversation->id],['seen', '=', 0]])->get();
        foreach($messagesForYou as $message){
            $message->seen = true;
            $message->save();
        }
        $receiver = User::find($rid);
        $listing = Listing::find($lid);
        $ifBuyer = $conversation->user_id == $userId;

        return view('app.message.conversation')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'))  
            ->with('messageCount', $this->getNumberUnreadMessages())
            ->with('receiver', $receiver)
            ->with('listing', $listing)
            ->with('ifBuyer', $ifBuyer)
            ->with('messages', $messages);
    }
    public function getMessages(){
        $rid = Route::input('rid'); //This is your chatfriend
        $lid = Route::input('lid'); 
        $receiver = User::find($rid);
        $userId = Auth::user()->id;


        $conversations = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $userId],['r_user_id', '=', $rid]])->get();
        $conversations2 = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $rid],['r_user_id', '=', $userId]])->get()->union($conversations);
        if($conversations2->count() > 0){
            $conversation = $conversations2->first();

        }

        $messagesForYou = Message::where([['r_user_id', '=', $userId],['conversation_id', '=', $conversation->id],['seen', '=', 0]])->get();
        // $htmlNewMessages = "";
        foreach($messagesForYou as $message){

            //message html first bread
            // $htmlNewMessages = $htmlNewMessages.'<div class="card">';
            // $htmlNewMessages = $htmlNewMessages.'<div class="card-body bg-info">';
            
            //message html burger
            // $htmlNewMessages = $htmlNewMessages.'<p class="lead">'.$message->message.'</p>';

            //message html bottom bread
            // $htmlNewMessages = $htmlNewMessages.'</div></div>';            

            $message->seen = true;
            $message->save();
        }
        return view('app.message.ajax.messagebubble')->with('messages', $messagesForYou);
        //return response()->json(array('newmessages'=> $htmlNewMessages), 200);

    }
    public function getAllMessagesCount(){
        $uid = Route::input('uid');
        $count = Message::where([['r_user_id', '=', $uid],['seen', '=', 0]])->get()->count();
        return response()->json(array('count'=> $count), 200);
    }
    public function getMessagesCount(){
        $uid = Route::input('uid'); //This is your chatfriend
        $lid = Route::input('lid'); 
        $userId = Auth::user()->id;

        $conversations = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $userId],['r_user_id', '=', $uid]])->get();
        $conversations2 = Conversation::where([['listing_id', '=', $lid],['user_id', '=', $uid],['r_user_id', '=', $userId]])->get()->union($conversations);
        if($conversations2->count() > 0){
            $conversation = $conversations2->first();

        }

        $newMessagesCount = Message::where([['user_id', '=', $uid],['r_user_id', '=', $userId],['conversation_id', '=', $conversation->id],['seen', '=', 0]])->get()->count();
        
        return response()->json(array('count'=> $newMessagesCount), 200);

    }
    public function getMessagesCards(){
        $userId = Auth::user()->id;


        // $messagesReceived = Message::select('user_id as user_id', 'created_at')
        //                 ->groupBy('user_id', 'created_at' )
        //                 ->where([
        //                     ['r_user_id', '=', $userId],
        //                     ['seen', '=', 0]])->oldest()
        //                 ->get()->sortByDesc('created_at')->pluck('user_id');
        // $placeholders = implode(',',array_fill(0, count($messagesReceived), '?'));

        $newconversations = [];
        $messagesReceived = Message::select('conversation_id')->groupBy('conversation_id')->where([['r_user_id', '=', $userId],['seen', '=', 0]])->get();
        if($messagesReceived->count() > 0){
            foreach($messagesReceived as $message){
                array_push($newconversations, $message->conversation_id);
            }
        }

        $conversations = Conversation::whereIn('id', $newconversations)->orderBy('updated_at', 'desc')->get();

        // $conversations = Conversation::where([['user_id', '=', $userId],['r_user_id', '<>', 0]])->get();
        // $conversations2 = Conversation::where([['user_id', '<>', 0],['r_user_id', '=', $userId]])->get()->union($conversations)->orderBy('updatedAt', 'desc');
        if($conversations->count() > 0){
            $cards = $conversations;
            foreach($cards as $card){
                $newMessagesCount = Message::where([['r_user_id', '=', $userId],['conversation_id', '=', $card->id],['seen', '=', 0]])->get()->count();
                if($newMessagesCount > 0){
                    $card['count'] = $newMessagesCount;
                    if($card->user_id == $userId){
                        $listener = $card->user2;
                    }else{
                        $listener = $card->user;
                    }
                    $card['listener'] = $listener;
                    $card['listing'] = Listing::find($card->listing_id);
                    $card['html'] = view('app.message.ajax.conversationcard')->with('convo', $card)->render();

                }else{

                }
            }
        }else{
            $cards = [];
        }

        
        return response()->json(array('cards'=> $cards), 200);
        //return response()->json(array('cards'=> $messagesReceived), 200);
    }
    public function getMessagesGuest(){
        $userId = Auth::user()->id;
        $messagesForYou = Message::where([['user_id', '=', 0],['r_user_id', '=', $userId],['seen', '=', 0]])->latest()->get();
        $htmlNewMessages = "";
        foreach($messagesForYou as $message){

            $message->seen = true;
            $message->save();

            $convo = Conversation::find($message->conversation_id);
            $message["listing"] = Listing::find($convo->listing_id);
        }
        return view('app.message.ajax.guestmessages')->with('messagesFromGuests', $messagesForYou);
        //return response()->json(array('newmessages'=> $htmlNewMessages), 200);
    }
}
