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
		<div class="col-lg-9">
			<div class="row justify-content-center howitworks">
				<div class="col-md-12">
					<h3>For Buyers</h3>
					<hr>
				</div>
				<div class="col-md-12 mb-4">
					<div class="row">
                		<div class="col-md-4 mb-3">
                			<div class="card card-body">
                				<div class="avatar">
                					<img src="/images/undraw_wireframing_nxyi.svg" class="img-fluid" alt="Step 1 - Create An Account">
                				</div>
                				<h6>Step 1</h6>
                				<h4>Create An Account</h4>
                				<p>Be a Gemhead by creating an account for free.</p>
                			</div>
                		</div>
                		<div class="col-md-4 mb-3">
                			<div class="card card-body">
                				<div class="avatar">
                					<img src="/images/undraw_social_dashboard_k3pt.svg" class="img-fluid" alt="Step 2 - Post and Share">
                				</div>
                				<h6>Step 2</h6>
                				<h4>Post and Share</h4>
                				<p>Start posting what you're looking and share it.</p>
                			</div>
                		</div>
                		<div class="col-md-4 mb-3">
                			<div class="card card-body">
                				<div class="avatar">
                					<img src="/images/undraw_work_chat_erdt.svg" class="img-fluid" alt="Step 3 - Wait for Sellers">
                				</div>
                				<h6>Step 3</h6>
                				<h4>Wait for Sellers</h4>
                				<p>Just relax and wait for incoming messages from interested sellers.</p>
                			</div>
                		</div>
                	</div>
				</div>

				<div class="col-md-12 mt-2">
					<h3>For Sellers</h3>
					<hr>
				</div>
				<div class="col-md-12">
					<div class="row">
                		<div class="col-md-4 mb-3">
                			<div class="card card-body">
                				<div class="avatar">
                					<img src="/images/undraw_add_to_cart_vkjp.svg" class="img-fluid" alt="Step 1 - Search for Items">
                				</div>
                				<h6>Step 1</h6>
                				<h4>Search for Items</h4>
                				<p>Browse through our gems that people are looking for.</p>
                			</div>
                		</div>
                		<div class="col-md-4 mb-3">
                			<div class="card card-body">
                				<div class="avatar">
                					<img src="/images/undraw_work_chat_erdt.svg" class="img-fluid" alt="Step 2 - Message Buyers">
                				</div>
                				<h6>Step 2</h6>
                				<h4>Message Buyers</h4>
                				<p>Send a message and leave your contact to interested buyers.</p>
                			</div>
                		</div>
                		<div class="col-md-4 mb-3">
                			<div class="card card-body">
                				<div class="avatar">
                					<img src="/images/undraw_wireframing_nxyi.svg" class="img-fluid" alt="Step 3 - Create An Account">
                				</div>
                				<h6>Step 3</h6>
                				<h4>Create An Account</h4>
                				<p>View the the interested buyer's details by creating an account.</p>
                			</div>
                		</div>
                	</div>
				</div>
			</div>
		</div>
	</div>
</div>



@endsection
