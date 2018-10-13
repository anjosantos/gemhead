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

<div class="container ">
    <div class="row justify-content-center">
        <div class="col-sm-6">
            <h2>Messages</h2>
        </div>
        <div class="w-100"></div>

        <div class="col-sm-6">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" href="#guests" role="tab" data-toggle="tab">Guests</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#conversations" role="tab" data-toggle="tab">Conversations</a>
                </li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade active show" id="guests">
                    <div id="guestmessages">
                        @foreach($messagesFromGuests as $message)

                            <div class="card convos mb-3">
                                <div class="row m-0">
                                    <div class="col-3 no-padding">
                                        <img class="img-fluid" src="/storage/images/{{$message->listing->image}}" alt="{{$message->listing->title}}">
                                    </div>
                                    <div class="card-body col-9">
                                        <div class="row">
                                            <div class="col">
                                                <h4>{{$message->listing->title}} ({{$message->contact}})</h4> 
                                                <!-- PUT CONVO/MESSAGE -->
                                            </div>
                                            <div class="date">
                                                <span>{{$message->created_at}}</span>
                                            </div>
                                        </div>
                                        
                                        <p>{{$message->message}}</p>z
                                    </div>
                                </div>
                            </div>
                            
                            
                        @endforeach
                    </div>
                </div>

                <div role="tabpanel" class="tab-pane fade" id="conversations">
                    @foreach($convos as $convo)
                        <div id="card_{{$convo->listener->id}}_{{$convo->listing_id}}" class="card convos mb-3">
                            <a href="/message/conversation/{{$convo->listener->id}}/{{ $convo->listing_id }}">
                                <div class="row m-0">
                                    <div class="col-3 no-padding">
                                        <img class="img-fluid" src="/storage/images/{{$convo->listing->image}}" alt="{{$convo->listing->title}}">
                                    </div>
                                    <div class="col-9 card-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <h5>{{$convo->listing->title}}
                                                    @if($convo->count>0)
                                                        <span id="badge_{{$convo->listener->id}}_{{$convo->listing_id}}" class="badge badge-danger">
                                                            {{$convo->count}}
                                                        </span>
                                                    @endif
                                                </h5>
                                            </div>
                                            <div class="col-sm-6">
                                                <p>{{$convo->listener->name}}</p>
                                            </div>
                                            <div class="date">
                                                <p>{{$convo->listener->updated_at}}</p>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </a>

                        </div>
                    @endforeach
                </div>
            </div>
            <hr>
        </div>
    </div>

</div>


@endsection