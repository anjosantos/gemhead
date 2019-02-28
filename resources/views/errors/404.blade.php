@extends('layouts.noseo')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
    	<div class="col-sm-8 text-center mt-4">
    		<img src="/images/empty.svg" class="img-fluid" width="400px">
    		<h1 class="mt-4">Error 404!</h1>
    		<p>Looks like you're lost! The you were looking for doesn't exist.</p>
    		<a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>

    	</div>
    </div>
</div>

@endsection
