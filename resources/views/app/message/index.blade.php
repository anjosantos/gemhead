@extends('layouts.main')

@section('content')
<h1>Your Messages</h1>
    
    
@foreach($users as $user)

    <div class="card">
    <div class="card-body">
        <a href="/message/conversation/{{$user->id}}"><h4 class="card-title">{{$user->name}}</h4></a>
    </div>
    </div>
    
    
@endforeach

<h3>Guest Messages</h3>
@foreach($messagesFromGuests as $message)

    <div class="card">
    <div class="card-body">
        <h4 class="card-title">Guest {{$messagesFromGuestsCount--}}</h4>
        <p class="card-text lead">{{$message->message}}</p>
    </div>
    </div>
    
    
@endforeach

@endsection