@extends('layouts.login')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="card card-nohover mb-5 card-notification">
                <div class="card-body text-center">
                    <i class="material-icons mt-4">email</i>
                    <h4 class="mt-2 mb-2">You've successfully updated your email!</h4>
                    <p>Log into your account to start posting your wishlist.</p>
                    <a href="{{ url('/login') }}" class="btn btn-primary mb-4">Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection