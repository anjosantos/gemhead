<div class="container">
	<div class="row">
		<div class="col-sm-9">
			<h1>Looking for something?</h1>
    		<p class="lead mb-4">Post what you're looking for and let sellers find you.</p>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-9">
			@if(isset(Auth::user()->email))
				<a class="btn btn-primary mb-2 col-sm-2" href="{{ route('listing.create') }}">Post a Gem</a>
			@else
				<a class="btn btn-primary mb-2 col-sm-2" href="{{ route('register') }}">Create a Post</a>
			@endif
			<a class="btn btn-outline-white mb-2 col-sm-2" href="{{ route('listing.all') }}">Explore</a>
		</div>
		
	</div>
</div>