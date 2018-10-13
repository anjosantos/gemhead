@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){

    setInterval(function(){
        callUnseenMessages();
    }, 3000);

    function callUnseenMessages(){
        $.ajax({
            type:'GET',
            url:'/message/getmessages/{{$receiver->id}}/{{$listing->id}}',
            success:function(data){
                //alert(data.newmessages);
                $('#messages').append(data.newmessages);
            }
        });
    
    }
    $('#messages').scrollTop($('#messages')[0].scrollHeight);
    
});
</script>

<a href="{{ URL::previous() }}">Go Back</a>

<div class="container ">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-nohover">
                <div class="card-body">
                    <div class="row m-0">
                        <div class="col-3 card-img">
                            <img class="img-fluid" src="/storage/images/{{$listing->image}}" alt="{{$listing->title}}">
                        </div>
                        <div class="col-9 card-body">
                            <h5>{{$listing->title}}</h5>
                            <p>{{$receiver->name}}</p>
                        </div>
                    </div>
                </div>
                <div><hr class="m-0"></div>
                <div class="convo-message">
                    <div id="messages">
                        @foreach($messages as $message)
                            <div class="card card-nohover mb-3 {{ Auth::user()->id == $message->user->id ? 'float-right' : 'float-left'}}">
                                <div class="card-body {{ Auth::user()->id == $message->user->id ? 'bg-recipient' : 'bg-sender' }}">
                                    <p class="mb-1">{{$message->message}}</p>
                                    <span class="date">{{$message->created_at}}</span>
                                </div>
                            </div>
                            
                        @endforeach
                    </div>

                    <div class="convo-message-field">
                        {!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
                            {{Form::hidden('rid',$receiver->id)}}
                            {{Form::hidden('lid',$listing->id)}}
                            <div class="form-group">
                                {{Form::label('message', 'Message')}}
                                {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Enter Message'])}}
                            </div>
                            <div class="text-right">
                                {{Form::submit('Send', ['class' => 'btn btn-primary'])}}
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


@endsection
