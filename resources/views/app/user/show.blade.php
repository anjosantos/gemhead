@extends('layouts.headervisible')

@section('content')
<div class="container ">
    <div class="row ">
        <div class="col-sm-3 mb-3">
            <div class="card card-nohover user-details">
                <div class="user-avatar">
                    <span>{{$user->initials}}</span>
                </div>
                <div class="card-text text-center">
                    <h4>{{$user->name}}</h4>
                    <hr class="mb-0">
                </div>
                
                @if(isset(Auth::user()->email))
                    <div class="card-body">
                        <div class="card-text mb-3">
                            <h6>Email:</h6>
                            <p class="card-text">{{$user->email}}</p>
                        </div>
                        <div class="card-text mb-3">
                            <h6>Number:</h6>
                            <p class="card-text">{{$user->number}}</p>
                        </div>
                    </div>
                @else
                    <div class="card-text">
                        {!! Form::open(['url' => '/register', 'method' => 'GET', 'id' => 'formAlertCreateAcct']) !!}
                            <button type="button" data-toggle="modal" data-target="#modalCreateAcct" class="btn btn-white no-boxshadow" onclick="document.getElementById('modalCreateAcctForm').value = 'formAlertCreateAcct'"><i class="material-icons">call</i> Show Contact Details</button>
                        {!! Form::close() !!}
                        @if(isset(Auth::user()->email))
                        @else
                        @endif
                    </div>
                @endif
            </div>
            
        </div>
    

@if(count($listings) > 0)
        <div class="col-sm-9">
            <h4>Wishlist</h4>
            <hr class="mb20">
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
                                        @if(isset(Auth::user()->email) && Auth::user()->id == $listing->user_id)
                                            <div class="item-buttons">
                                                <button onclick="location.href='/listing/{{$listing->id}}/edit';" class="btn-edit" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="material-icons">edit</i></button>

                                                @if($listing->status == Config::get('constants.activity_status.INACTIVE'))
                                                    {!! Form::open(['url' => '/listing/activate/'.$listing->id, 'method' => 'GET', 'id' => 'formActivateListing'.$listing->id]) !!}
                                                        <button type="button" class="btn-archive" data-toggle="modal" data-target="#modalActivateListing" onclick="document.getElementById('modalActivateListingForm').value = 'formActivateListing{{$listing->id}}'"><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Activate">unarchive</i></button>
                                                    {!! Form::close() !!}
                                                @elseif($listing->status == Config::get('constants.activity_status.ACTIVE'))
                                                    {!! Form::open(['url' => '/listing/deactivate/'.$listing->id, 'method' => 'GET', 'id' => 'formDeactivateListing'.$listing->id]) !!}
                                                        <button type="button" class="btn-archive" data-toggle="modal" data-target="#modalDeactivateListing" onclick="document.getElementById('modalDeactivateListingForm').value = 'formDeactivateListing{{$listing->id}}'"><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Deactivate">archive</i></button>
                                                    {!! Form::close() !!}

                                                @endif
                                                {!! Form::open(['url' => '/listing/delete/'.$listing->id, 'method' => 'GET', 'id' => 'formDeleteListing'.$listing->id]) !!}
                                                    <button type="button" class="btn-delete" data-toggle="modal" data-target="#modalDeleteListing" onclick="document.getElementById('modalDeleteListingForm').value = 'formDeleteListing{{$listing->id}}'"><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Delete">delete</i></button>
                                                {!! Form::close() !!}
                                            </div>
                                        @endif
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

@else
    <div class="row justify-content-center mb-5">
        <div class="col-sm-8 text-center mt-4">
            <img src="/images/create.svg" class="img-fluid" width="400px">
            <h1 class="mt-4">No Active Gems!</h1>

        </div>
    </div>
@endif
    <div class="row justify-content-center">
        <div class="col-sm-9 mt-3">
            {{$listings-> links()}}
        </div>
    </div>

</div>

@endsection

@section('additional-javascript')

<script>
    $(document).ready(function(){

        $('#shownumberbtn').click(function(e){
            e.preventDefault();
            alert('ANJO');
        });
    });
</script>

@endsection
@section('socialshare')
    <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-5c4bff16c08dbd4d"></script>
@endsection