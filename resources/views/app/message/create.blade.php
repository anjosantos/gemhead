@extends('layouts.main')

@section('content')
<h1>Send Message</h1>
<br />
<br />
{!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
    {{Form::hidden('rid',$rid)}}
    <div class="form-group">
        {{Form::label('message', 'Message')}}
        {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Enter Message'])}}
    </div>
    <div>
        {{Form::submit('Send', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
