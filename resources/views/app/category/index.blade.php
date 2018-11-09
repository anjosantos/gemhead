@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>Categories</h2>
            <hr>   
            @if(count($categories) > 0)
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody> 
                    @foreach($categories as $category)
                        <tr>
                        <td>{{$category->id}}</td>
                        <td>
                            <p class="mb-2">
                                <strong>{{$category->subname}}</strong>
                            </p>
                            <p>{{$category->name}}</p>
                        </td>
                        <td>
                            <button onclick="location.href='/category/{{$category->id}}';" class="btn btn-icon default" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="material-icons">edit</i></button>
                            {!! Form::open(['action' => ['CategoriesController@destroy', $category->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
                                {{Form::hidden('_method','DELETE')}}
                                <button type="button" class="btn btn-icon danger""><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Delete">delete_forever</i></button>
                            {!! Form::close() !!}
                        </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{$categories->links()}}
            @endif
        </div>

        <div class="col-md-3">
            <div class="card card-nohover mb-5">
                <div class="card-header">
                    <h5 class="mt-2 mb-2">New Category</h5>
                </div>

                <div class="card-body">
                    {!! Form::open(['action' => 'CategoriesController@store', 'method' => 'POST']) !!}
                        <div class="form-group">
                            {{Form::label('name', 'Category Name', ['class' => 'col-form-label'])}}
                            {{Form::text('name', '', ['class' => 'form-control', 'placeholder' => 'Enter Category Name'])}}
                        </div>
                        <div class="form-group">
                            {{Form::label('subname', 'Sub Category Name', ['class' => 'col-form-label'])}}
                            {{Form::text('subname', '', ['class' => 'form-control', 'placeholder' => 'Enter Subcategory Name'])}}
                        </div>
                        <div class="text-center">
                            {{Form::submit('Create Category', ['class' => 'btn btn-primary'])}}
                        </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
