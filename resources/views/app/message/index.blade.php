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
            var lid = id.split("_")[2];
                $.ajax({
                    type:'GET',
                    url:'/message/getmessagescount/'+userid+'/'+lid,
                    success:function(data){
                        if(data.count>0 && $('#badge_'+userid+'_'+lid).html() != data.count){
                            $('#'+id).html(data.count);
                            $('#card_'+userid+'_'+lid).remove().prependTo('#cards');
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
                        var lid = id.split("_")[2];
                        
                        if(userid == cards[x].listener.id && lid == cards[x].listing_id){
                            withinGlobal = true;
                        }
                    });
                    if(withinGlobal == false){
                        $('#cards').prepend('<div id="card_'+cards[x].listener.id+'_'+cards[x].listing_id+'" class="card"><div class="card-body"><a href="/message/conversation/'+cards[x].listener.id+'/'+cards[x].listing_id+'"><h4 class="card-title">'+cards[x].listener.name+' ('+cards[x].listing.title+')<span id="badge_'+cards[x].listener.id+'_'+cards[x].listing_id+'" class="badge badge-danger">'+cards[x].count+'</span></h4></a></div></div>');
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
@foreach($convos as $convo)
    <div id="card_{{$convo->listener->id}}_{{$convo->listing_id}}" class="card">
        <div class="card-body">
            <a href="/message/conversation/{{$convo->listener->id}}/{{ $convo->listing_id }}"><h4 class="card-title">{{$convo->listener->name}} ({{$convo->listing->title}})<span id="badge_{{$convo->listener->id}}_{{$convo->listing_id}}" class="badge badge-danger">@if($convo->count>0){{$convo->count}}@endif</span></h4></a>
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