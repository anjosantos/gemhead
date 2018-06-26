@extends('layouts.main')

@section('content')
<h1>Locations</h1>
<br />
<br />
@if(count($locations) > 0)
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Country</th>
            <th scope="col">Province</th>
            <th scope="col">City</th>
            <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($locations as $location)
            <tr>
            <th scope="row"><a href="/location/{{$location->id}}">{{$location->id}}</a></th>
            <td>{{$location->country}}</td>
            <td>{{$location->province}}</td>
            <td>{{$location->city}}</td>
            <td>
                {!! Form::open(['action' => ['LocationsController@destroy', $location->id], 'method' => 'POST']) !!}
                    {{Form::hidden('_method','DELETE')}}
                    {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
                {!! Form::close() !!}
            </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{$locations-> links()}}
@endif

<br />
<br />
<h2>Create New Location</h2>
{!! Form::open(['action' => 'LocationsController@store', 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('country', 'Country')}}
        {{Form::text('country', '', ['class' => 'form-control', 'placeholder' => 'Enter Country'])}}
    </div>
    <div class="form-group">
        {{Form::label('province', 'Province')}}
        {{Form::text('province', '', ['class' => 'form-control', 'placeholder' => 'Enter Province'])}}
    </div>
    <div class="form-group">
        {{Form::label('city', 'City')}}
        {{Form::text('city', '', ['class' => 'form-control', 'placeholder' => 'Enter City'])}}
    </div>
    <div>
        {{Form::submit('Create Location', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
