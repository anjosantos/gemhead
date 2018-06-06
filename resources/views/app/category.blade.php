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
            <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($categories as $category)
            <tr>
            <th scope="row">{{$category->id}}</th>
            <td>{{$category->name}}</td>
            <td></td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<br />
<br />
{!! Form::open(['url' => 'category/new/submit']) !!}
    <div class="form-group">
        {{Form::label('name', 'Category Name')}}
        {{Form::text('name', '', ['class' => 'form-control', 'placeholder' => 'Enter Category Name'])}}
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