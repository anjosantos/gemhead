@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){

    $('#updatepwbtn').click(function(){

        if($('#newpassword').val() != $('#confirmpassword').val() ){
            alert('New Password does not match Confirm Password!');
            return false;
        }
    });
    
    
});
</script>
<h1>Change Password</h1>
<a class="btn btn-primary" href="/settings">Go Back</a>
<br />
<br />
{!! Form::open(['action' => 'SettingsController@updatePassword', 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('oldpassword', 'Old Password')}}
        {{Form::password('oldpassword', ['class' => 'form-control', 'placeholder' => 'Enter Old Password'])}}
    </div>
    <div class="form-group">
        {{Form::label('newpassword', 'New Password')}}
        {{Form::password('newpassword', ['class' => 'form-control', 'placeholder' => 'Enter New Password'])}}
    </div>
    <div class="form-group">
        {{Form::label('confirmpassword', 'Confirm Password')}}
        {{Form::password('confirmpassword', ['class' => 'form-control', 'placeholder' => 'Confirm Password'])}}
    </div>
    <div>
        {{Form::submit('Update Password', ['id' => 'updatepwbtn', 'class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}
@endsection
