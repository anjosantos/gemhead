@extends('layouts.main')

@section('content')
<h1>Attributes</h1>
<br />
<br />
@if(count($attributes) > 0)
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($attributes as $attribute)
            <tr>
            <th scope="row"><a href="/attribute/{{$attribute->id}}">{{$attribute->id}}</a></th>
            <td>{{$attribute->name}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<br />
<br />
{!! Form::open(['action' => 'AttributesController@store', 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('name', 'Attribute Name')}}
        {{Form::text('name', '', ['class' => 'form-control', 'placeholder' => 'Enter Attribute Name'])}}
    </div>
    <div>
        {{Form::submit('Create Attribute', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection