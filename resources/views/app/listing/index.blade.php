@extends('layouts.main')

@section('content')

<div class="container ">
    <div class="row justify-content-center">
        <div class="col-sm-9">
            <h2>Your Listings</h2>
        </div>
        <div class="w-100"></div>
        <div class="col-sm-9">
            <hr>
        </div>
    </div>
@if(count($listings) > 0)
    <div class="row justify-content-center">
        <div class="col-sm-9">
            <div class="row">
                @foreach($listings as $listing)
                    <div class="col-md-4">
                        <div class="card item">
                            <div class="item-thumbnail">
                                <div class="item-image">
                                    <div class="wrapper">
                                        <div class="item-buttons">
                                            <button onclick="location.href='/listing/{{$listing->id}}/edit';" class="btn-edit"><i class="material-icons">edit</i></button>

                                            @if($listing->status == "inactive")
                                                {!! Form::open(['url' => '/listing/activate/'.$listing->id, 'method' => 'GET', 'id' => 'formActivateListing'.$listing->id]) !!}
                                                    <button type="button" class="btn-archive" data-toggle="modal" data-target="#modalActivateListing" onclick="document.getElementById('modalActivateListingForm').value = 'formActivateListing{{$listing->id}}'"><i class="material-icons">unarchive</i></button>
                                                {!! Form::close() !!}
                                            @elseif($listing->status == "active")
                                                {!! Form::open(['url' => '/listing/deactivate/'.$listing->id, 'method' => 'GET', 'id' => 'formDeactivateListing'.$listing->id]) !!}
                                                    <button type="button" class="btn-archive" data-toggle="modal" data-target="#modalDeactivateListing" onclick="document.getElementById('modalDeactivateListingForm').value = 'formDeactivateListing{{$listing->id}}'"><i class="material-icons">archive</i></button>
                                                {!! Form::close() !!}

                                            @endif

                                            {!! Form::open(['action' => ['ListingsController@destroy', $listing->id], 'method' => 'POST', 'id' => 'formDeleteListing'.$listing->id]) !!}
                                                {{Form::hidden('_method','DELETE')}}
                                                <button type="button" class="btn-delete" data-toggle="modal" data-target="#modalDeleteListing" onclick="document.getElementById('modalDeleteListingForm').value = 'formDeleteListing{{$listing->id}}'"><i class="material-icons">delete</i></button>

                                            {!! Form::close() !!}
                                        </div>
                                        <a href="/listing/{{$listing->id}}" class="item-view">View Listing</a>
                                    </div>
                                    <img style="width:100%" class="card-img-top" src="/storage/images/{{$listing->image}}" alt="{{$listing->category->subname}}">
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <h4 class="card-title">{{$listing->title}}</h4>
                                <p class="card-text lead">{{$listing->category->name}}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
    </div>
    <div class="row">
        {{$listings-> links()}}
    </div>
</div>
@endif


@endsection
