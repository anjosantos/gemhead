<div class="container">
	<div class="row">
		<div class="col-sm-6">
			<h1>Post what you're looking for</h1>
    		<p class="lead mb-4">Let sellers find you</p>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-9">
			<form class="form-inline hero-search" action="{{ route('listing.create') }}">
			  	<div class="form-group mb-2">
			    	<label for="inputPassword2" class="sr-only">Create Post</label>
			    	<input type="text" name="title" class="form-control" id="hero-search-bar" placeholder="I am looking for...">
			  	</div>
			  	<button type="submit" class="btn btn-primary mb-2 col-sm-2">Create Post</button>
			</form>
		</div>
		
	</div>
</div>