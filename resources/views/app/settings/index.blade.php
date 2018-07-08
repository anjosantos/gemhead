@extends('layouts.main')

@section('content')
<h1>Settings</h1>

<br />
<br />
<h4>Account Settings</h4>
{!! Form::open(['action' => ['UsersController@update', $user->id], 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('name', 'Name')}}
        {{Form::text('name', $user->name, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('number', 'Number')}}
        {{Form::text('number', $user->number, ['class' => 'form-control'])}}
    </div>
    {{Form::hidden('_method','PUT')}}
    <div>
        {{Form::submit('Update Account', ['class' => 'btn btn-primary'])}}
        <a href="/settings/changepassword">Change Password</a>
    </div>
{!! Form::close() !!}
{!! Form::open(['action' => ['UsersController@updateEmail', $user->id], 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('email', 'Email')}}
        {{Form::text('email', $user->email, ['class' => 'form-control'])}}
    </div>
    <div>
        {{Form::submit('Update Email', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}
@endsection
