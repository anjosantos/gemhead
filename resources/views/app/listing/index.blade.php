@extends('layouts.main')

@section('content')
<h1>Your Listings</h1>
<br />
<br />
@if(count($listings) > 0)
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Title</th>
            <th scope="col">Condition</th>
            <th scope="col">Budget</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody> 
        @foreach($listings as $listing)
            <tr>
            <th scope="row"><a href="/listing/{{$listing->id}}">{{$listing->id}}</a></th>
            <td>{{$listing->title}}</td>
            <td>{{$listing->condition}}</td>
            <td>{{$listing->budget}}</td>
            <td>{{$listing->status}}</td>
            <td>
                <a href="/listing/{{$listing->id}}/edit" class="btn btn-primary">Update</a>
                {!! Form::open(['action' => ['ListingsController@destroy', $listing->id], 'method' => 'POST']) !!}
                    {{Form::hidden('_method','DELETE')}}
                    {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
                {!! Form::close() !!}
                @if($listing->status == "inactive")
                    <a href="/listing/activate/{{$listing->id}}" class="btn btn-primary">Activate</a>
                @elseif($listing->status == "active")
                    <a href="/listing/deactivate/{{$listing->id}}" class="btn btn-danger">Deactivate</a>
                @endif
            </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{$listings-> links()}}
@endif

<a href="/listing/create" class="btn btn-primary">Create New Listing</a>

@endsection
