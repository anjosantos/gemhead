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
                            <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                                <div class="item-image">
                                    <div class="wrapper">
                                        <div class="item-buttons">
                                            <button onclick="location.href='/listing/{{$listing->id}}/edit';" class="btn-edit"><i class="material-icons">edit</i></button>

                                            @if($listing->status == "inactive")
                                                <button onclick="location.href='/listing/activate/{{$listing->id}}';" class="btn-archive"><i class="material-icons">unarchive</i></button>
                                            @elseif($listing->status == "active")
                                                <button onclick="location.href='/listing/deactivate/{{$listing->id}}';" class="btn-archive"><i class="material-icons">archive</i></button>

                                            @endif

                                            {!! Form::open(['action' => ['ListingsController@destroy', $listing->id], 'method' => 'POST']) !!}
                                                {{Form::hidden('_method','DELETE')}}
                                                <button type="submit" class="btn-delete"><i class="material-icons">delete</i></button>

                                            {!! Form::close() !!}
                                        </div>
                                        <a href="/listing/{{$listing->id}}" class="item-view">View Listing</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <h4 class="card-title"><a href="/listing/{{$listing->id}}">{{$listing->title}}</a></h4>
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
