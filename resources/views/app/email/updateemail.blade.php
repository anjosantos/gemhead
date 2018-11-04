@extends('layouts.login')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="card card-nohover mb-5 card-notification">
                <div class="card-body text-center">
                    <i class="material-icons mt-4">email</i>
                    <h4 class="mt-2 mb-2">Verify your email</h4>
                    <p>You need to verify your email to continue using Gemhead.</p>
                    <a href="gem.test/updateemail/{{$email_token}}" class="btn btn-primary mb-4">Verify</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


