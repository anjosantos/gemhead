@extends('layouts.main')

@section('content')
<a class="btn btn-default" href="{{ url()->previous() }}">Go Back</a>
<h1>Attributes - {{$attribute->name}}</h1>
<h3>Edit Attribute</h3>

{!! Form::open(['action' => ['AttributesController@update', $attribute->id], 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('name', 'Attribute Name')}}
        {{Form::text('name', $attribute->name, ['class' => 'form-control'])}}
        {{Form::hidden('_method','PUT')}}
    </div>
    <div class="form-group">
        {{Form::label('type', 'Type')}}
        {{Form::select('type', [Config::get('constants.attribute_types.OPTIONS') => 'Options', Config::get('constants.attribute_types.NUMERIC') => 'Numeric', Config::get('constants.attribute_types.TEXT') => 'Text'], $attribute->type, ['class' => 'form-control'])}}
    </div>
    <div>
        {{Form::submit('Update Attribute', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}
<div>
    {!! Form::open(['action' => ['AttributesController@destroy', $attribute->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
        {{Form::hidden('_method','DELETE')}}
        {{Form::submit('Delete Attribute', ['class' => 'btn btn-danger'])}}
    {!! Form::close() !!}
</div>
<br />
<br />
@if($attribute->type == 0)
    <h3>Values</h3>
    @if(count($attribute->values) > 0)
        <table class="table">
            <thead>
                <tr>
                <th scope="col">Name</th>
                <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody> 
            @foreach($attribute->values as $value)
                <tr>
                    <td>{{$value->value}}</td>
                    <td>
                        {!! Form::open(['action' => ['AttributeValuesController@destroy', $value->id], 'method' => 'POST']) !!}
                            {{Form::hidden('_method','DELETE')}}
                            {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
                        {!! Form::close() !!}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <br />
    <br />
    {!! Form::open(['action' => 'AttributeValuesController@store', 'method' => 'POST']) !!}
        <div class="form-group">
            {{Form::hidden('id', $attribute->id)}}
            {{Form::label('value', 'Value Name')}}
            {{Form::text('value', '', ['class' => 'form-control', 'placeholder' => 'Enter Value Name'])}}
        </div>
        <div>
            {{Form::submit('Add Value', ['class' => 'btn btn-primary'])}}
        </div>
    {!! Form::close() !!}

    <br />
    <br />
@endif

@endsection