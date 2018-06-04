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
            </tr>
        </thead>
        <tbody> 
        @foreach($locations as $location)
            <tr>
            <th scope="row">{{$location->id}}</th>
            <td>{{$location->country}}</td>
            <td>{{$location->province}}</td>
            <td>{{$location->city}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<br />
<br />
{!! Form::open(['url' => 'location/new/submit']) !!}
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

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection