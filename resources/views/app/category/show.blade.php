@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="row">
                <div class="col-sm-6">
                    <h2>{{$category->name}}</h2>
                </div>
                <div class="col-sm-6 buttonTitle">
                    <a class="btn btn-outline-md-default" href="{{ route('category.index') }}"><i class="material-icons">arrow_back</i> Back</a>
                    {!! Form::open(['action' => ['CategoriesController@destroy', $category->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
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
                        {!! Form::open(['action' => ['CategoriesController@update', $category->id], 'method' => 'POST']) !!}
                            <div class="form-group">
                                {{Form::label('name', 'Category Name', ['class' => 'col-form-label'])}}
                                {{Form::text('name', $category->name, ['class' => 'form-control'])}}
                                {{Form::hidden('_method','PUT')}}
                            </div>
                            <div class="form-group">
                                {{Form::label('subname', 'Subcategory Name', ['class' => 'col-form-label'])}}
                                {{Form::text('subname', $category->subname, ['class' => 'form-control'])}}
                            </div>
                            <div class="text-center mb-3">
                                {{Form::submit('Update Category', ['class' => 'btn btn-primary'])}}
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
                <div class="col-sm-3">
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-sm-8">
                    <h2>Attributes</h2>
                    <hr>
                    @if(count($category->attributes) > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Order</th>
                                <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($category->attributes->sortByDesc('order') as $attribute)
                                <tr>
                                    <td>{{$attribute->id}}</td>
                                    <td>{{$attribute->name}}</td>
                                    <td>{{$attribute->description}}</td>
                                    <td>{{$attribute->order}}</td>
                                    <td scope="col">
                                        <a href="{{ route('attribute.show', [ $attribute->id ]) }}">Edit</a>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="{{ route('category.removeattribute', [ 'cid' => $category->id, 'aid' => $attribute->id ]) }}" class="">Remove</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

                <div class="col-sm-4">
                    <h2>Add Attributes</h2>
                    <hr>
                    @if(count($notattributes) > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($notattributes as $notattribute)
                                <tr>
                                    <td>
                                        <a href="{{ route('attribute.show', [ $notattribute->id ]) }}">{{$notattribute->id}}</a>
                                    </td>
                                    <td>{{$notattribute->name}}</td>
                                    <td>{{$notattribute->description}}</td>
                                    <td><a href="{{ route('category.addattribute', [ 'cid' => $category->id, 'aid' => $notattribute->id ]) }}" class="btn btn-icon default">Add</a></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

@endsection