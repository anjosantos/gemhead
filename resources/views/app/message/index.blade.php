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



@endsection