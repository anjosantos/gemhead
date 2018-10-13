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



<div class="container ">
    <div class="row justify-content-center">
        <div class="col-sm-4">
            <div class=" card card-nohover convo-item">
                <div class="card-body">
                    <div class="card-img">
                        <img class="img-fluid mb-3" src="/storage/images/{{$listing->image}}">
                    </div>
                    <div class="card-text">
                        <h5><a href="/listing/{{$listing->id}}" target="_blank">{{$listing->title}} <i class="material-icons">open_in_new</i></a></h5>
                        <p>{{$receiver->name}}</p>
                    </div>
                </div>
                <hr class="m-0">
                <div class="row">
                    <div class="col text-center" id="backBtn">
                        <a href="{{ URL::previous() }}" class="btn-white"><i class="material-icons">arrow_back</i> Back</a>
                    </div>
                </div>
                
            </div>
            
        </div>
        <div class="col-md-6">
            <div class="card card-nohover">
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
