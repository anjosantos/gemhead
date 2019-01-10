@extends('layouts.generic')

@section('additional-css')
<style>

	.slottt-machine-recipe {
		margin: 0px auto;
		width: 100%;
		margin-top: 50px;
	}

	.slottt-machine-recipe__mask {
		width: 100%;
		height: 150px;
		overflow: hidden; 
		position: relative;
		display: inline-block;
		margin-bottom: 10px;
	}

	.slottt-machine-recipe__items_container {
		position: absolute;
	}

	.slottt-machine-recipe__item {
		min-height: 150px;
		max-height: 150px;
		margin: 0px;
		padding: 0px;
		background-size: contain;
	}

	/* Typography */

	body .slottt-machine-recipe {
		font-family: Helvetica, Arial, sans serif;
	}

	.recipe_if, .recipe_then {
		font-weight: bold;
		font-size: 30px;
		width: 100%;
	}

	.tagline {
		font-weight: normal;
		font-size: 24px;
	}
	@media screen and (min-width: 768px) {
		.slottt-machine-recipe {
			width: 700px;
		}
		.recipe_if, .recipe_then {
			font-size: 80px;
		}
	}
</style>

@endsection

@section('content')

<header class="public-page">
	<div class="container">
		<div class="row">
			<div class="col-sm-6">
				<h1>THE LUCKY GEMHEAD!</h1>
				<p class="lead mb-4">You should have a verified account to join.</p>
			</div>
		</div>
	</div>
</header>

<div class="main container mt-5 mb-5">
    <div class="row">            
	    <div class="col-sm-12">
			<div class="card card-nohover card-body">
				<h4 class="ml-0 ml-md-5 mt-0 mt-md-4">And the winner is.....</h4>
				<div class="wrapper text-center">
					<div class="slottt-machine-recipe">
						<div class="slottt-machine-recipe__mask" id="wordbox">
							<div class="slottt-machine-recipe__items_container recipe_if">
							</div>
						</div>
					</div>
					<button type="button" class="spnbtn btn btn-primary mb-5">SPIN</button>
				</div>
			</div>
		</div>        
	</div>
  
</div>



@endsection

@section('additional-javascript')

<script>
	var wordlist = [
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
		@foreach($users as $user)
			'{{$user->name}}',
		@endforeach
	]

	function buildSlotItem (text) {
		return $('<div>').addClass('slottt-machine-recipe__item')
						.text(text)
	}

	function buildSlotContents ($container, wordlist) {
	$items = wordlist.map(buildSlotItem);
	$container.append($items);
	}

	function popPushNItems ($container, n) {
		$children = $container.find('.slottt-machine-recipe__item');
		$children.slice(0, n).insertAfter($children.last());

		if (n === $children.length) {
		popPushNItems($container, 1);
		}
	}
	function rotateContents ($container, n) {
		setTimeout(function () {
		popPushNItems($container, n);
		$container.css({top: 0});
		}, 300);    
	}

	function randomSlotttIndex(max) {
		var randIndex = (Math.random() * max | 0);
		return (randIndex > 10) ? randIndex : randomSlotttIndex(max);
	}
	
	function animate() {
		var wordIndex = randomSlotttIndex(wordlist.length);
		$wordbox.animate({top: -wordIndex*150}, 500, 'swing', function () {
			rotateContents($wordbox, wordIndex);
		});
	}

	$('.spnbtn').click(function(e){
		e.preventDefault();
		animate();
	});

	$(function () {
		$wordbox = $('#wordbox .slottt-machine-recipe__items_container');
		buildSlotContents($wordbox, wordlist);  
		buildSlotContents($wordbox, wordlist);  
		buildSlotContents($wordbox, wordlist);  
		buildSlotContents($wordbox, wordlist);  
		
	});
</script>
@endsection