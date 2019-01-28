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

                            <div class="col-md-8 mb-3">
                                {!! Form::label('location', 'Location (Meetups)', ['class'=>'col-form-label']) !!}
                                <div class="btn-select">
                                    <select name="cities[]" class="form-control city" id="city" multiple="multiple" required>
                                        {!! $alllocationsHtml !!}
                                    </select>
                                    <svg viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                                </div>
                            </div>

                            {{Form::hidden('_method','PUT')}}
                            <div class="col-md-8 text-center mt-4">
                                {{Form::submit('Update Account', ['class' => 'btn btn-primary mb-3'])}}
                                <a href="{{ route('settings.changepassword') }}" class="btn btn-link">Change Password</a>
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
@section('additional-javascript')

<script>

    //LOCATION LOGIC
    $('#city').select2({
        placeholder: "Pick a City...",
        allowClear: true,
        multiple:true
    });

    var locationValueSplit = "{{ $currentLocations }}".split(",");
    $('#city').val(locationValueSplit).select2();

</script>
@endsection
