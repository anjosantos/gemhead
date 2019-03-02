@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>Attributes</h2>
            <hr>

            @if(count($attributes) > 0)
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Type</th>
                        <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($attributes as $attribute)
                        <tr>
                        <td>{{$attribute->id}}</td>
                        <td>{{$attribute->name}}</td>
                        <td>{{$attribute->description}}</td>

                            @if($attribute->type == Config::get('constants.attribute_types.NUMERIC'))
                                <td>Numeric</td>
                            @elseif($attribute->type == Config::get('constants.attribute_types.TEXT'))    
                                <td>Text</td>
                            @else
                                <td>Options</td>
                            @endif

                        <td>
                            <button onclick="location.href='{{ route('attribute.show', [ $attribute->id ]) }}';" class="btn btn-icon default" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="material-icons">edit</i></button>
                            {!! Form::open(['action' => ['AttributesController@destroy', $attribute->id], 'method' => 'POST']) !!}
                                {{Form::hidden('_method','DELETE')}}
                                <button type="submit" class="btn btn-icon danger""><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Delete">delete_forever</i></button>
                            {!! Form::close() !!}
                        </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{$attributes->links()}}
            @endif
        </div>

        <div class="col-md-3">
            <div class="card card-nohover mb-5">
                <div class="card-header">
                    <h5 class="mt-2 mb-2">New Attribute</h5>
                </div>

                <div class="card-body">
                    {!! Form::open(['action' => 'AttributesController@store', 'method' => 'POST']) !!}
                        <div class="form-group">
                            {{Form::label('name', 'Attribute Name', ['class' => 'col-form-label'])}}
                            {{Form::text('name', '', ['class' => 'form-control', 'placeholder' => 'Enter Attribute Name'])}}
                        </div>
                        <div class="form-group">
                            {{Form::label('description', 'Attribute Description', ['class' => 'col-form-label'])}}
                            {{Form::text('description', '', ['class' => 'form-control', 'placeholder' => 'Enter Attribute Description'])}}
                        </div>
                        <div class="form-group">
                            {{Form::label('type', 'Type', ['class' => 'col-form-label'])}}
                            {{Form::select('type', [Config::get('constants.attribute_types.OPTIONS') => 'Options', Config::get('constants.attribute_types.NUMERIC') => 'Numeric', Config::get('constants.attribute_types.TEXT') => 'Text'], null, ['class' => 'form-control', 'placeholder' => 'Pick a Type...'])}}
                        </div>
                        <div class="form-group">
                            {{Form::label('order', 'Attribute Order', ['class' => 'col-form-label'])}}
                            {{Form::text('order', 0, ['class' => 'form-control', 'placeholder' => 'Enter Attribute Order'])}}
                        </div>

                        <div class="text-center">
                            {{Form::submit('Create Attribute', ['class' => 'btn btn-primary'])}}
                        </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>



@endsection