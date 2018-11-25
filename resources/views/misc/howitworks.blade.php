@extends('layouts.generic')

@section('content')

<header class="page-about">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-sm-6 text-center">
				<h1>How It Works</h1>
			</div>
		</div>
	</div>
</header>

<div class="main container mt-5 mb-5">
	<div class="row justify-content-center">
		<div class="col-md-9">
			<div class="row">
				<div class="col-sm-12">
					<ul class="nav nav-tabs" role="tablist">
		                <li class="nav-item">
		                    <a class="nav-link active" href="#buyers" role="tab" data-toggle="tab">For Buyers</a>
		                </li>
		                <li class="nav-item">
		                    <a class="nav-link" href="#sellers" role="tab" data-toggle="tab">For Sellers</a>
		                </li>
		            </ul>

		            <div class="tab-content">
		                <div role="tabpanel" class="tab-pane fade active show" id="buyers">
		                	<h3>TAB1</h3>
		                </div>

		                <div role="tabpanel" class="tab-pane fade" id="sellers">
		                	<h3>TAB2</h3>
		                </div>
		            </div>
				</div>
			</div>
		</div>
	</div>
</div>



@endsection
