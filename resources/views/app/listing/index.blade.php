@extends('layouts.main')

@section('content')
@if(count($listings) > 0)
<div class="container ">
    <div class="row justify-content-center">
        <div class="col-sm-9">
            <h2>Your Wishlist</h2>
        </div>
        <div class="w-100"></div>
        <div class="col-sm-9">
            <hr>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-sm-9">
            <div class="row">
                @foreach($listings as $listing)
                    <div class="col-md-4">
                        <div class="card item">
                        @if(substr($listing->image, 0, strlen('noimage')) === 'noimage')
                            <div class="item-thumbnail" style="background: url(/images/placeholders/{{$listing->image}}) center center; background-size: cover;">
                        @else
                            <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                        @endif
                                <div class="item-image">
                                    <div class="wrapper">
                                        @if($listing->status == Config::get('constants.activity_status.INACTIVE'))
                                            <div class="item-status inactive">
                                                <span>Inactive</span>
                                            </div>
                                        @elseif($listing->status == Config::get('constants.activity_status.ACTIVE'))
                                            <div class="item-status active">
                                                <span>Active</span>
                                            </div>
                                        @endif
                                        <div class="item-buttons">
                                            <button onclick="location.href='/listing/{{$listing->id}}/edit';" class="btn-edit" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="material-icons">edit</i></button>

                                            @if($listing->status == Config::get('constants.activity_status.INACTIVE'))
                                                {!! Form::open(['url' => route('listing.activate', [ $listing->id ]), 'method' => 'GET', 'id' => 'formActivateListing'.$listing->id]) !!}
                                                    <button type="button" class="btn-archive" data-toggle="modal" data-target="#modalActivateListing" onclick="document.getElementById('modalActivateListingForm').value = 'formActivateListing{{$listing->id}}'"><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Activate">unarchive</i></button>
                                                {!! Form::close() !!}
                                            @elseif($listing->status == Config::get('constants.activity_status.ACTIVE'))
                                                {!! Form::open(['url' => route('listing.deactivate', [ $listing->id ]), 'method' => 'GET', 'id' => 'formDeactivateListing'.$listing->id]) !!}
                                                    <button type="button" class="btn-archive" data-toggle="modal" data-target="#modalDeactivateListing" onclick="document.getElementById('modalDeactivateListingForm').value = 'formDeactivateListing{{$listing->id}}'"><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Deactivate">archive</i></button>
                                                {!! Form::close() !!}

                                            @endif
                                            {!! Form::open(['url' => route('listing.delete', [ $listing->id ]), 'method' => 'GET', 'id' => 'formDeleteListing'.$listing->id]) !!}
                                                <button type="button" class="btn-delete" data-toggle="modal" data-target="#modalDeleteListing" onclick="document.getElementById('modalDeleteListingForm').value = 'formDeleteListing{{$listing->id}}'"><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Delete">delete</i></button>
                                            {!! Form::close() !!}
                                        </div>
                                        <a href="/listing/{{$listing->id}}" class="item-view">View Gem</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <h4 class="card-title"><a href="/listing/{{$listing->id}}">{{$listing->title}}</a></h4>

                                <div class="row">
                                    <div class="col item-details">
                                        <h6 class="mb-1">Budget</h6>
                                        <p>₱ {{$listing->budget}}</p>
                                    </div>
                                    <div class="col item-details">
                                        <h6 class="mb-1">Condition</h6>
                                        <p>{{Config::get('constants.conditions.'.($listing->condition))}}</p>
                                    </div>
                                </div>
                                
                                <p class="card-text lead">{{$listing->category->subname}}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
    </div>
    <div class="row justify-content-center">
        <div class="col-sm-9 mt-3">
            {{$listings-> links()}}
        </div>
    </div>

</div>
@else
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-sm-8 text-center mt-4">
            <img src="/images/create.svg" class="img-fluid" width="400px">
            <h1 class="mt-4">Create your first gem!</h1>
            <p>Post what you're looking for and let sellers find you.</p>
            <a href="/listing/create" class="btn btn-primary">Create New Gem</a>

        </div>
    </div>
</div>
@endif


@endsection
