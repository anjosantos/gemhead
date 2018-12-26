@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="row">
                <div class="col-sm-6">
                    <h2>#{{$location->id}}</h2>
                </div>
                
                <div class="col-sm-6 buttonTitle">
                    <a class="btn btn-outline-md-default" href="{{ url()->previous() }}"><i class="material-icons">arrow_back</i> Back</a>
                    {!! Form::open(['action' => ['LocationsController@destroy', $location->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
                        {{Form::hidden('_method','DELETE')}}
                        <button type="submit" class="btn btn-outline-md-default"><i class="material-icons">delete</i> <span>Delete</span></button>
                    {!! Form::close() !!}
                </div>
                <div class="col-sm-12">
                    <hr>
                </div>
            </div>

            <div class="card card-nohover card-body">              
                {!! Form::open(['action' => ['LocationsController@update', $location->id], 'method' => 'POST']) !!}
                    <div class="form-group">
                        {{Form::label('country', 'Country', ['class' => 'col-form-label'])}}
                        {{Form::text('country', $location->country, ['class' => 'form-control'])}}
                    </div>
                    <div class="form-group">
                        {{Form::label('province', 'Province', ['class' => 'col-form-label'])}}
                        {{Form::text('province', $location->province, ['class' => 'form-control'])}}
                    </div>
                    <div class="form-group">
                        {{Form::label('city', 'City', ['class' => 'col-form-label'])}}
                        {{Form::text('city', $location->city, ['class' => 'form-control'])}}
                    </div>
                    {{Form::hidden('_method','PUT')}}
                    <div class="text-center mb-3">
                        {{Form::submit('Update Location', ['class' => 'btn btn-primary'])}}
                    </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>

@endsection