@extends('layouts.main')

@section('content')
<h1>Send Message</h1>
<br />
<br />
@foreach($messages as $message)
    <div class="card">
    <div class="card-body {{ Auth::user()->id == $message->user->id ? 'bg-success text-right' : 'bg-info' }}">
        <p class="lead">{{$message->message}}</p>
    </div>
    </div>
    
    
@endforeach
{!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
    {{Form::hidden('rid',$receiver->id)}}
    <div class="form-group">
        {{Form::label('message', 'Message')}}
        {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Enter Message'])}}
    </div>
    <div>
        {{Form::submit('Send', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
