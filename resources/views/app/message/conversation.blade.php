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
    
});
</script>
<h1>Conversation: {{$receiver->name}} ({{$listing->title}})</h1>
<br />
<br />
<div id="messages">
@foreach($messages as $message)
    <div class="card">
    <div class="card-body {{ Auth::user()->id == $message->user->id ? 'bg-success text-right' : 'bg-info' }}">
        <p class="lead">{{$message->message}}</p>
    </div>
    </div>
    
@endforeach
</div>
{!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
    {{Form::hidden('rid',$receiver->id)}}
    {{Form::hidden('lid',$listing->id)}}
    <div class="form-group">
        {{Form::label('message', 'Message')}}
        {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Enter Message'])}}
    </div>
    <div>
        {{Form::submit('Send', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
