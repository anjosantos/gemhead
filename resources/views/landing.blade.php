@extends('layouts.landing')

@section('content')

<div class="row">            
    <div class="col-sm-12">
		<h2 class="mb-5">People are looking for these items</h2>
	</div>        
</div>

@if(count($listings) > 0)
    <div class="row justify-content-center mb-3">
        @foreach($listings as $listing)
            <div class="col-md-3">
                <a href="/listing/{{$listing->id}}" class="item">
                    <div class="card item">
					@if(substr($listing->image, 0, strlen('noimage')) === 'noimage')
						<div class="item-thumbnail" style="background: url(/images/placeholders/{{$listing->image}}) center center; background-size: cover;">
						</div>
					@else
						<div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
						</div>
					@endif
                        
                        <div class="card-body">
                            <h4 class="card-title">{{$listing->title}}</h4>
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
                </a>
            </div>
        @endforeach
    </div>
    <div class="row">
    	<div class="col-sm-12 text-center mb-3">
    		<a href="{{ route('listing.all') }}" class="btn btn-primary">View All Gems</a>
    	</div>
    </div>


</div>
@endif

@endsection
