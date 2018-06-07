@extends('layouts.main')

@section('content')
<a class="btn btn-default" href="{{ url()->previous() }}">Go Back</a>
<h1>Categories</h1>
<br />
<br />
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            </tr>
        </thead>
        <tbody> 
            <tr>
            <th scope="row">{{$category->id}}</th>
            <td>{{$category->name}}</td>
            </tr>
        </tbody>
    </table>


<br />
<br />
{!! Form::open(['action' => ['CategoriesController@update', $category->id], 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('name', 'Category Name')}}
        {{Form::text('name', $category->name, ['class' => 'form-control'])}}
        {{Form::hidden('_method','PUT')}}
    </div>
    <div>
        {{Form::submit('Edit Category', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}
<br />
<div>
    {!! Form::open(['action' => ['CategoriesController@destroy', $category->id], 'method' => 'POST', 'class' => 'pull-right']) !!}
        {{Form::hidden('_method','DELETE')}}
        {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
    {!! Form::close() !!}
</div>
<br />
<h2>Attributes</h2>
@if(count($category->attributes) > 0)
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($category->attributes as $attribute)
            <tr>
            <th scope="row"><a href="/attribute/{{$attribute->id}}">{{$attribute->id}}</a></th>
            <td>{{$attribute->name}}</td>
            <th scope="col"><a href="">Remove</a></th>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
<br />
<br />
<h2>Attributes not part of {{$category->name}}</h2>
@if(count($notattributes) > 0)
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($notattributes as $notattribute)
            <tr>
            <th scope="row"><a href="/attribute/{{$notattribute->id}}">{{$notattribute->id}}</a></th>
            <td>{{$notattribute->name}}</td>
            <th scope="col"><a href="">Add</a></th>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection