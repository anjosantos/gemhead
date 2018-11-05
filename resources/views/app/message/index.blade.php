@extends('layouts.main')

@section('content')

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
                    @if(empty($messagesFromGuests))
                        <div id="guestNoMessagesAlert" class="emptyState text-center mt-4">
                            <img src="/images/no-message.svg" class="img-fluid" width="400px">
                            <h4 class="mt-4">You don't have any messages yet!</h4>
                        </div>
                    @endif
                    <div id="guestmessages">
                        @include('app.message.ajax.index_guestmessages')
                    </div>
                </div>

                <div role="tabpanel" class="tab-pane fade" id="conversations">
                    @if(empty($convos))
                        <div id="noMessagesAlert" class="emptyState text-center mt-4">
                            <img src="/images/no-message.svg" class="img-fluid" width="400px">
                            <h4 class="mt-4">You don't have any messages yet!</h4>
                        </div>
                    @endif
                    <div id="conversation_cards">
                        @foreach($convos as $convo)
                            <div id="card_{{$convo->listener->id}}_{{$convo->listing_id}}" class="card convos mb-3">
                                <a href="/message/conversation/{{$convo->listener->id}}/{{ $convo->listing_id }}">
                                    <div class="row m-0">
                                        <div class="item-thumbnail" style="background: url(/storage/images/{{$convo->listing->image}}) center center; background-size: cover;">
                                        </div>
                                        <div class="col-9 card-body">
                                            <h6>{{$convo->listing->title}}</h6>
                                            <h5>{{$convo->listener->name}}
                                                @if($convo->count>0)
                                                    <span id="badge_{{$convo->listener->id}}_{{$convo->listing_id}}" class="badge badge-danger">
                                                        {{$convo->count}}
                                                    </span>
                                                @endif
                                            </h5>
                                            <!-- <p>{{$convo->listener->name}}</p> -->
                                            <div class="date">
                                                <p>{{$convo->listener->updated_at}}</p>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </a>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@section('additional-javascript')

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
                                $('#card_'+userid+'_'+lid).remove().prependTo('#cards').hide().fadeIn('slow');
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
                        $('#conversation_cards div.card').each(function (index, value) { 
                            var id = $(this).attr('id');
                            var userid = id.split("_")[1];
                            var lid = id.split("_")[2];
                            
                            if(userid == cards[x].listener.id && lid == cards[x].listing_id){
                                withinGlobal = true;
                            }
                        });
                        if(withinGlobal == false){
                            $('#noMessagesAlert').fadeOut(300, function() { 
                                $(this).remove(); 
                                setTimeout(function(){ $('#conversation_cards').prepend(cards[x].html).hide().fadeIn('slow'); }, 1000);
                            });
                            if($('#noMessagesAlert').length == 0){
                                $('#conversation_cards').prepend(cards[x].html).hide().fadeIn('slow');
                            }
                        }
                    }
                }
            });

            $.ajax({
                type:'GET',
                url:'/message/getmessagesguest/{{Auth::user()->id}}',
                success:function(data){
                    if(data != ""){
                        $('#guestNoMessagesAlert').fadeOut(300, function() { 
                            $(this).remove(); 
                            setTimeout(function(){ $('#guestmessages').prepend(data).hide().fadeIn('slow'); }, 1000);
                        });
                        if($('#guestNoMessagesAlert').length == 0){
                            $('#guestmessages').prepend(data).hide().fadeIn('slow');
                        }
                    }
                }
            });
        }, 3000);

    });
</script>

@endsection
