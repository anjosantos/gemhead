@extends('layouts.landing')

@section('content')

<div class="row">            
    <div class="col-sm-12">
		<h2 class="mb-5">Checkout what other people are looking for</h2>
	</div>        
</div>

<!-- <div class="row categories"> 
	<div class="col-sm mb-3">
		<div class="card no-padding">
			<div class="card-img">
				
			</div>
			<div class="card-body align-self-center">
				<h5>Category 1</h5>
			</div>
		</div>
	</div>
	<div class="col-sm mb-3">
		<div class="card no-padding">
			<div class="card-img">
				
			</div>
			<div class="card-body align-self-center">
				<h5>Category 2</h5>
			</div>
		</div>
	</div>
	<div class="col-sm mb-3">
		<div class="card no-padding">
			<div class="card-img">
				
			</div>
			<div class="card-body align-self-center">
				<h5>Category 3</h5>
			</div>
		</div>
	</div>

	<div class="w-100"></div>

	<div class="col-sm mb-3">
		<div class="card no-padding">
			<div class="card-img">
				
			</div>
			<div class="card-body align-self-center">
				<h5>Category 4</h5>
			</div>
		</div>
	</div>
	<div class="col-sm mb-3">
		<div class="card no-padding">
			<div class="card-img">
				
			</div>
			<div class="card-body align-self-center">
				<h5>Category 5</h5>
			</div>
		</div>
	</div>
	<div class="col-sm mb-3">
		<div class="card no-padding">
			<div class="card-img">
				
			</div>
			<div class="card-body align-self-center">
				<h5>Category 6</h5>
			</div>
		</div>
	</div>
</div> -->

@if(count($listings) > 0)
    <div class="row justify-content-center">
        <div class="col-sm-12">
            <div class="row">
                @foreach($listings as $listing)
                    <div class="col-md-3">
                        <a href="/listing/{{$listing->id}}" class="item">
                            <div class="card item">
                                <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                                </div>
                                
                                <div class="card-body">
                                    <h4 class="card-title">{{$listing->title}}</h4>
                                    <p class="card-text lead">{{$listing->category->name}}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        
    </div>


</div>
@endif

@endsection
