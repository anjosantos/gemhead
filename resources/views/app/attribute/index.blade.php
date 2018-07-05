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
            <th scope="col">Type</th>
            <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($attributes as $attribute)
            <tr>
            <th scope="row"><a href="/attribute/{{$attribute->id}}">{{$attribute->id}}</a></th>
            <td>{{$attribute->name}}</td>
            
                @if($attribute->type == Config::get('constants.attribute_types.NUMERIC'))
                    <td>Numeric</td>
                @elseif($attribute->type == Config::get('constants.attribute_types.TEXT'))    
                    <td>Text</td>
                @else
                    <td>Options</td>
                @endif
            
            <td>
                {!! Form::open(['action' => ['AttributesController@destroy', $attribute->id], 'method' => 'POST']) !!}
                    {{Form::hidden('_method','DELETE')}}
                    {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
                {!! Form::close() !!}
            </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{$attributes->links()}}
@endif

<br />
<br />
<h2>Create New Attribute</h2>
{!! Form::open(['action' => 'AttributesController@store', 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('name', 'Attribute Name')}}
        {{Form::text('name', '', ['class' => 'form-control', 'placeholder' => 'Enter Attribute Name'])}}
    </div>
    <div class="form-group">
        {{Form::label('type', 'Type')}}
        {{Form::select('type', [Config::get('constants.attribute_types.OPTIONS') => 'Options', Config::get('constants.attribute_types.NUMERIC') => 'Numeric', Config::get('constants.attribute_types.TEXT') => 'Text'], null, ['class' => 'form-control', 'placeholder' => 'Pick a Type...'])}}
    </div>

    <div>
        {{Form::submit('Create Attribute', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection