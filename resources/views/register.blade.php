@extends('layouts.login')

@section('content')
<div class="signincontainer">
    {!! Form::open(['url'=> route('register.submit'), 'class'=>'form-signin']) !!}
        <img class="mb-4" src="https://getbootstrap.com/assets/brand/bootstrap-solid.svg" alt="" width="72" height="72">
        <h1 class="h3 mb-3 font-weight-normal">Please register</h1>
        
        <label for="inputName" class="sr-only">Full name</label>
        <input name="name" type="text" id="inputName" class="form-control" placeholder="Full name" required autofocus>
        
        <label for="inputEmail" class="sr-only">Email address</label>
        <input name="email" type="email" id="inputEmail" class="form-control" placeholder="Email address" required autofocus>
        
        <label for="inputPassword" class="sr-only">Password</label>
        <input name="password" type="password" id="inputPassword" class="form-control" placeholder="Password" required>

        <button class="btn btn-lg btn-primary btn-block" type="submit">Register</button>
    {!! Form::close() !!}

</div>
@endsection
