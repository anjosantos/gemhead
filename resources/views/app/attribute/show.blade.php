@extends('layouts.main')

@section('content')
<a class="btn btn-default" href="{{ url()->previous() }}">Go Back</a>
<h1>Attributes - {{$attribute->name}}</h1>
<br />
<br />
@if(count($attribute->values) > 0)
    <table class="table">
        <thead>
            <tr>
            <th scope="col">Values</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($attribute->values as $value)
            <tr>
                <td>{{$value->value}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<br />
<br />
{!! Form::open(['url' => '/attribute/addValue']) !!}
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

{!! Form::open(['action' => ['AttributesController@update', $attribute->id], 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('name', 'Attribute Name')}}
        {{Form::text('name', $attribute->name, ['class' => 'form-control'])}}
        {{Form::hidden('_method','PUT')}}
    </div>
    <div>
        {{Form::submit('Edit Attribute', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}
<div>
    {!! Form::open(['action' => ['AttributesController@destroy', $attribute->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
        {{Form::hidden('_method','DELETE')}}
        {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
    {!! Form::close() !!}
</div>
@endsection