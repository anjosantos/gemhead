@extends('layouts.main')

@section('content')

<div class="container page-settings">
    <div class="row justify-content-center">
        <div class="col-sm-5">
            <h2>You Listings</h2>
        </div>
        <div class="col-sm-4">
            <a href="/listing/create" class="btn btn-primary">Create New Listing</a>
        </div>
        <div class="w-100"></div>
        <div class="col-sm-9">
            <hr>
        </div>
    </div>

    <div class="row justify-content-center">
        @foreach($listings as $listing)
            <div class="col-md-3">
                <a href="/listing/{{$listing->id}}/edit" class="item">
                    <div class="card">
                        <div class="item-thumbnail">
                            <div class="item-status">{{$listing->status}}</div>
                            <img style="width:100%" class="card-img-top" src="/storage/images/{{$listing->image}}" alt="{{$listing->category->subname}}">
                        </div>
                        
                        <div class="card-body">
                            <h4 class="card-title">{{$listing->title}}</h4>
                            <p class="card-text lead">{{$listing->category->subname}}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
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
                @if($listing->status == Config::get('constants.activity_status.INACTIVE'))
                    <a href="/listing/activate/{{$listing->id}}" class="btn btn-primary">Activate</a>
                @elseif($listing->status == Config::get('constants.activity_status.ACTIVE'))
                    <a href="/listing/deactivate/{{$listing->id}}" class="btn btn-danger">Deactivate</a>
                @endif
            </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{$listings-> links()}}
@endif


@endsection
