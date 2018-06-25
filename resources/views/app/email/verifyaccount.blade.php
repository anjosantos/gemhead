@extends('layouts.landing')

@section('content')
<h3>Click the Link To Verify Your Email</h3>
Click the following link to verify your email: <a href="gem.test/verifyemail/{{$email_token}}">link</a> 



@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection