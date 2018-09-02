@extends('layouts.main')

@section('content')
<h1>Send Message</h1>
<br />
<br />
{!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
    {{Form::hidden('rid',$rid)}}
    {{Form::hidden('lid',$lid)}}

    @if($isguest)
        <div class="form-group">
            {{Form::label('contactinfo', 'Email or Contact Number')}}
            {{Form::text('contactinfo', '', ['class' => 'form-control', 'placeholder' => 'Enter Contact Info'])}}
        </div>
    @endif
    <div class="form-group">
        {{Form::label('message', 'Message')}}
        {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Enter Message'])}}
    </div>
    <div>
        {{Form::submit('Send', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
