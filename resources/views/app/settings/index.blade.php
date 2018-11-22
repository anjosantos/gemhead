@extends('layouts.login')

@section('content')

<div class="container page-settings">
    <div class="row justify-content-center">
        <div class="col-sm-6">
            <h2>Settings</h2>
        </div>
        <div class="w-100"></div>
        <div class="col-sm-6">
            <hr>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h5 class="mt-2 mb-2">Account Settings</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    {!! Form::open(['action' => ['UsersController@update', $user->id], 'method' => 'POST']) !!}
                        <div class="form-group row justify-content-center">
                            <div class="col-md-8 mb-3">
                               {{Form::label('name', 'Name', ['class'=>'col-form-label'])}}
                                {{Form::text('name', $user->name, ['class' => 'form-control'])}} 
                            </div>
                            <div class="col-md-8 mb-3">
                                {{Form::label('number', 'Number', ['class'=>'col-form-label'])}}
                                {{Form::text('number', $user->number, ['class' => 'form-control'])}}
                            </div>

                            {{Form::hidden('_method','PUT')}}
                            <div class="col-md-8 text-center mt-4">
                                {{Form::submit('Update Account', ['class' => 'btn btn-primary mb-3'])}}
                                <a href="/settings/changepassword" class="btn btn-link">Change Password</a>
                            </div>
                        </div>
                        
                    {!! Form::close() !!}
                </div>
                
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h5 class="mt-2 mb-2">Email Settings</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    {!! Form::open(['action' => ['UsersController@updateEmail', $user->id], 'method' => 'POST', 'id' => 'formUpdateEmail']) !!}
                        <div class="form-group row justify-content-center">
                            <div class="col-md-8 mb-3">
                                {{Form::label('email', 'Email', ['class'=>'col-form-label'])}}
                                {{Form::text('email', $user->email, ['class' => 'form-control'])}}
                            </div>
                            @if($user->updateemail != '')
                                <div class="col-md-8 alert alert-warning">
                                    An email was sent to your new email <b>({{$user->updateemail}})</b>. Please confirm in that email message to finish updating your email. Also make sure you are logged out while clicking the link.
                                </div>
                            @endif
                            <div class="col-md-8 text-center mt-4">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalUpdateEmail" onclick="document.getElementById('modalUpdateEmailForm').value = 'formUpdateEmail'">Update Email</button>
                            </div>
                        </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
