@extends('layouts.main')

@section('content')
<h1>Categories</h1>
<br />
<br />
@if(count($categories) > 0)
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Subname</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($categories as $category)
            <tr>
            <th scope="row"><a href="/category/{{$category->id}}">{{$category->id}}</a></th>
            <td>{{$category->name}}</td>
            <td>{{$category->subname}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{$categories->links()}}
@endif

<br />
<br />
<h2>Create New Category</h2>
{!! Form::open(['action' => 'CategoriesController@store', 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('name', 'Category Name')}}
        {{Form::text('name', '', ['class' => 'form-control', 'placeholder' => 'Enter Category Name'])}}
    </div>
    <div class="form-group">
        {{Form::label('subname', 'Sub Category Name')}}
        {{Form::text('subname', '', ['class' => 'form-control', 'placeholder' => 'Enter Subcategory Name'])}}
    </div>
    <div>
        {{Form::submit('Create Category', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection