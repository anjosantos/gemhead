@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="row">
                <div class="col-sm-6">
                    <h2>{{$attribute->name}}</h2>
                </div>

                <div class="col-sm-6 buttonTitle">
                    <a class="btn btn-outline-md-default" href="{{ route('attribute.index') }}"><i class="material-icons">arrow_back</i> Back</a>
                    {!! Form::open(['action' => ['AttributesController@destroy', $attribute->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
                        {{Form::hidden('_method','DELETE')}}
                        <button type="submit" class="btn btn-outline-md-default"><i class="material-icons">delete</i> <span>Delete</span></button>
                    {!! Form::close() !!}
                </div>
                <div class="col-sm-12">
                    <hr>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-8">
                    <div class="card card-nohover card-body">
                        {!! Form::open(['action' => ['AttributesController@update', $attribute->id], 'method' => 'POST']) !!}
                            <div class="form-group">
                                {{Form::label('name', 'Attribute Name', ['class' => 'col-form-label'])}}
                                {{Form::text('name', $attribute->name, ['class' => 'form-control'])}}
                                {{Form::hidden('_method','PUT')}}
                            </div>
                            <div class="form-group">
                                {{Form::label('description', 'Attribute Description', ['class' => 'col-form-label'])}}
                                {{Form::text('description', $attribute->description, ['class' => 'form-control'])}}
                            </div>
                            <div class="form-group">
                                {{Form::label('type', 'Type', ['class' => 'col-form-label'])}}
                                {{Form::select('type', [Config::get('constants.attribute_types.OPTIONS') => 'Options', Config::get('constants.attribute_types.NUMERIC') => 'Numeric', Config::get('constants.attribute_types.TEXT') => 'Text'], $attribute->type, ['class' => 'form-control'])}}
                            </div>
                            <div class="form-group">
                                {{Form::label('order', 'Attribute Order', ['class' => 'col-form-label'])}}
                                {{Form::text('order', $attribute->order, ['class' => 'form-control'])}}
                            </div>
                            <div class="text-center mb-3">
                                {{Form::submit('Update Attribute', ['class' => 'btn btn-primary'])}}
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>

            @if($attribute->type == 0)
                <div class="row mt-5">
                    <div class="col-sm-8">
                        <h2>Value</h2>
                        <hr>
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
                    </div>
                    <div class="col-sm-4">
                        <div class="card card-nohover">
                            <div class="card-header">
                                <h5 class="mt-2 mb-2">Add Value</h5>
                            </div>
                            <div class="card-body">
                                {!! Form::open(['action' => 'AttributeValuesController@store', 'method' => 'POST']) !!}
                                    <div class="form-group">
                                        {{Form::hidden('id', $attribute->id)}}
                                        {{Form::label('value', 'Value Name', ['class' => 'col-form-label'])}}
                                        {{Form::text('value', '', ['class' => 'form-control', 'placeholder' => 'Enter Value Name'])}}
                                    </div>
                                    <div class="text-center mb-3">
                                        {{Form::submit('Add Value', ['class' => 'btn btn-primary'])}}
                                    </div>
                                {!! Form::close() !!}
                            </div>

                        </div>

                    </div>
                </div>
            @endif
        </div>
    </div>
</div>






@endsection