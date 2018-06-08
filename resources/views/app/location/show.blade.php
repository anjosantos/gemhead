@extends('layouts.main')

@section('content')
<a class="btn btn-default" href="{{ url()->previous() }}">Go Back</a>
<h1>Location ID: {{$location->id}}</h1>
{!! Form::open(['action' => ['LocationsController@update', $location->id], 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('country', 'Country')}}
        {{Form::text('country', $location->country, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('province', 'Province')}}
        {{Form::text('province', $location->province, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('city', 'City')}}
        {{Form::text('city', $location->city, ['class' => 'form-control'])}}
    </div>
    {{Form::hidden('_method','PUT')}}
    <div>
        {{Form::submit('Update Location', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}
<div>
    {!! Form::open(['action' => ['LocationsController@destroy', $location->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
        {{Form::hidden('_method','DELETE')}}
        {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
    {!! Form::close() !!}
</div>
@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection