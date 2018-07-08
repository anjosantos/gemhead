@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){

    var globalcards = [];

    //AJAX to pull counts
    setInterval(function(){
        $('span.badge').each(function (index, value) { 
            var id = $(this).attr('id');
            var userid = id.split("_")[1];
                $.ajax({
                    type:'GET',
                    url:'/message/getmessagescount/'+userid,
                    success:function(data){
                        if(data.count>0 && $('#badge_'+userid).html() != data.count){
                            $('#'+id).html(data.count);
                            $('#card_'+userid).remove().prependTo('#cards');
                            //$('#card_'+userid).detach();
                            //$('#card_'+userid).prependTo('#cards');
                        }
                    }
                });
        });
    }, 3000);

    //AJAX to pull cards
    setInterval(function(){
        $.ajax({
            type:'GET',
            url:'/message/getmessagescards/{{Auth::user()->id}}',
            success:function(data){
                var cards = data.cards;
                
                for(x in cards){
                    //alert(globalcards.indexOf(cards[x].id) > -1);
                    var withinGlobal = false;
                    $('#cards div.card').each(function (index, value) { 
                        var id = $(this).attr('id');
                        var userid = id.split("_")[1];
                        
                        if(userid == cards[x].id){
                            withinGlobal = true;
                        }
                    });
                    if(withinGlobal == false){
                        $('#cards').prepend('<div id="card_'+cards[x].id+'" class="card"><div class="card-body"><a href="/message/conversation/'+cards[x].id+'"><h4 class="card-title">'+cards[x].name+'<span id="badge_'+cards[x].id+'" class="badge badge-danger">'+cards[x].count+'</span></h4></a></div></div>');
                    }
                }
            }
        });

        $.ajax({
            type:'GET',
            url:'/message/getmessagesguest/{{Auth::user()->id}}',
            success:function(data){
                $('#guestmessages').prepend(data.newmessages);
            }
        });
    }, 3000);

});
</script>
<h1>Your Messages</h1>
<div id="cards">
@foreach($users as $user)
    <div id="card_{{$user->id}}" class="card">
        <div class="card-body">
            <a href="/message/conversation/{{$user->id}}"><h4 class="card-title">{{$user->name}}<span id="badge_{{$user->id}}" class="badge badge-danger">@if($user->count>0){{$user->count}}@endif</span></h4></a>
        </div>
    </div>
@endforeach
</div>

<h3>Guest Messages</h3>
    <div id="guestmessages">
        @foreach($messagesFromGuests as $message)

            <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{$message->contact}}</h4>
                <p class="card-text lead">{{$message->message}}</p>
            </div>
            </div>
            
            
        @endforeach
    </div>
@endsection