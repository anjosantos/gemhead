@extends('layouts.main')

@section('content')
<h1>Create New Listing</h1>

<br />
<br />
{!! Form::open(['action' => 'ListingsController@store', 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('title', 'Title')}}
        {{Form::text('title', '', ['class' => 'form-control', 'placeholder' => 'Enter Title'])}}
    </div>
    <div class="form-group">
        {{Form::label('condition', 'Condition')}}
        {{Form::text('condition', '', ['class' => 'form-control', 'placeholder' => 'Enter Condition'])}}
    </div>
    <div class="form-group">
        {{Form::label('budget', 'Budget')}}
        {{Form::text('budget', '', ['class' => 'form-control', 'placeholder' => 'Enter Budget'])}}
    </div>
    <div class="form-group">
        {{Form::label('description', 'Description')}}
        {{Form::textarea('description', '', ['class' => 'form-control', 'placeholder' => 'Enter Description'])}}
    </div>

    <div>
        {{Form::submit('Create Listing', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
