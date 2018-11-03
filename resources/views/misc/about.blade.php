@extends('layouts.generic')

@section('content')

<header>
	<div class="container">
		<div class="row">
			<div class="col-sm-6">
				<h1>What are you looking for?</h1>
	    		<p class="lead mb-4">Let sellers find you</p>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-9">
				<form class="form-inline hero-search">
				  	<div class="form-group mb-2">
				    	<label for="inputPassword2" class="sr-only">Create Post</label>
				    	<input type="text" class="form-control" id="hero-search-bar" placeholder="I am looking for...">
				  	</div>
				  	<button type="submit" class="btn btn-primary mb-2 col-sm-2">Create Post</button>
				</form>
			</div>
			
		</div>
	</div>
</header>

<div class="main container mt-5 mb-5">
    <div class="row">            
	    <div class="col-sm-12">
			<h2 class="mb-5">About Us</h2>
		</div>        
	</div>

	<div class="row categories"> 
		<div class="col-sm mb-3">
			<div class="card">
				<div class="card-img">
					
				</div>
				<div class="card-body align-self-center">
					<h5>Category 1</h5>
				</div>
			</div>
		</div>
		<div class="col-sm mb-3">
			<div class="card">
				<div class="card-img">
					
				</div>
				<div class="card-body align-self-center">
					<h5>Category 2</h5>
				</div>
			</div>
		</div>
		<div class="col-sm mb-3">
			<div class="card">
				<div class="card-img">
					
				</div>
				<div class="card-body align-self-center">
					<h5>Category 3</h5>
				</div>
			</div>
		</div>

		<div class="w-100"></div>

		<div class="col-sm mb-3">
			<div class="card">
				<div class="card-img">
					
				</div>
				<div class="card-body align-self-center">
					<h5>Category 4</h5>
				</div>
			</div>
		</div>
		<div class="col-sm mb-3">
			<div class="card">
				<div class="card-img">
					
				</div>
				<div class="card-body align-self-center">
					<h5>Category 5</h5>
				</div>
			</div>
		</div>
		<div class="col-sm mb-3">
			<div class="card">
				<div class="card-img">
					
				</div>
				<div class="card-body align-self-center">
					<h5>Category 6</h5>
				</div>
			</div>
		</div>
	</div>  
</div>



@endsection
