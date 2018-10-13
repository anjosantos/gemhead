@extends('layouts.main')

@section('content')

<div class="container page-settings">
    <div class="row justify-content-center">
        <div class="col-sm-4">
            <div class=" card card-nohover mb-3">
                <div class="card-body">
                    <img class="w-100 mb-3" src="/storage/images/{{$listing->image}}">
                    <h5>{{$listing->title}}</h5>
                </div>
                <div><hr class="m-0"></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col mb-3">
                            <h6>Condition:</h6>
                            <p class="card-text">{{Config::get('constants.conditions.'.($listing->condition))}}</p>
                        </div>
                        <div class="col mb-3">
                            <h6>Budget:</h6>
                            <p class="card-text">{{$listing->budget}}</p>
                        </div>
                        <div class="w-100"></div>
                        <div id="attributes">  
                            {!!$attributeshtml!!}
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h3 class="mb-0">Send Message</h3>
                </div>
                <div><hr class="m-0"></div>
                <div class="card-body">
                    {!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
                        {{Form::hidden('rid',$rid)}}
                        {{Form::hidden('lid',$lid)}}
                        <div class="form-group row justify-content-center">
                            @if($isguest)
                                <div class="col-md-12 mb-3">
                                   {{Form::label('contactinfo', 'Email or Contact Number', ['class'=>'col-form-label'])}}
                                    {{Form::text('contactinfo', '', ['class' => 'form-control', 'placeholder' => 'Enter Contact Info'])}}
                                </div>
                            @endif
                            <div class="col-md-12 mb-3">
                                {{Form::label('message', 'Message', ['class'=>'col-form-label'])}}
                                {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Enter Message', 'required' => true])}}
                            </div>

                            <div class="col-md-8 text-center mt-4">
                                {{Form::submit('Send', ['class' => 'btn btn-primary mb-3'])}}
                            </div>
                        </div>
                        
                    {!! Form::close() !!}
                </div>
            
            </div>
        </div>
    </div>
</div>



@endsection
