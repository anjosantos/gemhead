@extends('layouts.main')

@section('content')

<div class="container page-settings">
    <div class="row justify-content-center">
        <div class="col-sm-6">
            <a class="btn btn-outline-primary mb-3" href="{{ route('settings.index') }}">Back</a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h5 class="mt-2 mb-2">Change Password</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    {!! Form::open(['action' => 'SettingsController@updatePassword', 'method' => 'POST']) !!}
                        <div class="form-group row justify-content-center">
                            <div class="col-md-8 mb-3">
                                {{Form::label('oldpassword', 'Old Password', ['class'=>'col-form-label'])}}
                                {{Form::password('oldpassword', ['class' => 'form-control', 'placeholder' => 'Enter Old Password'])}}
                            </div>
                            <div class="col-md-8 mb-3">
                                {{Form::label('newpassword', 'New Password', ['class'=>'col-form-label'])}}
                                {{Form::password('newpassword', ['class' => 'form-control', 'placeholder' => 'Enter New Password'])}}
                            </div>
                            <div class="col-md-8 mb-3">
                                {{Form::label('confirmpassword', 'Confirm Password', ['class'=>'col-form-label'])}}
                                {{Form::password('confirmpassword', ['class' => 'form-control', 'placeholder' => 'Confirm Password'])}}
                            </div>
                            <div class="col-md-8 text-center mt-4">
                                {{Form::submit('Update Password', ['id' => 'updatepwbtn', 'class' => 'btn btn-primary'])}}
                            </div>
                        </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('additional-javascript')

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

@endsection
