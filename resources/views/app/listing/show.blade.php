@extends('layouts.main')

@section('content')
<h1>Create New Listing</h1>

<br />
<br />
{!! Form::open(['action' => ['ListingsController@update', $listing->id], 'method' => 'POST']) !!}
    <div class="form-group">
        {{Form::label('title', 'Title')}}
        {{Form::text('title', $listing->title, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('condition', 'Condition')}}
        {{Form::text('condition', $listing->condition, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('budget', 'Budget')}}
        {{Form::text('budget', $listing->budget, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('description', 'Description')}}
        {{Form::textarea('description', $listing->description, ['class' => 'form-control'])}}
    </div>
    {{Form::hidden('_method','PUT')}}
    <div>
        {{Form::submit('Update Listing', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
