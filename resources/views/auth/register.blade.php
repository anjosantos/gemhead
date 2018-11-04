@extends('layouts.login')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="card card-nohover mb-5">
                <div class="card-header">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h4 class="mt-2 mb-2">Create a Free Account</h4>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group row justify-content-center">
                            <div class="col-md-8 mb-3">
                                <label for="name" class="col-form-label">{{ __('Name') }}</label>
                                <input id="name" type="text" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" placeholder="Your name" required autofocus>

                                @if ($errors->has('name'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="w-100"></div>

                            <div class="col-md-8 mb-3">
                                <label for="email" class="col-form-label text-md-right">{{ __('E-mail Address') }}</label>
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" placeholder="hello@email.com" required>

                                @if ($errors->has('email'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                            
                            <div class="w-100"></div>

                            <div class="col-md-8 mb-3">
                                {!! Form::label('number', 'Mobile Number', ['class'=>'col-form-label']) !!}
                                {!! Form::text('number', null, array('class'=>'form-control','placeholder'=>'+63 900 000 0000')) !!}
                            </div>
                            
                            <div class="w-100"></div>

                            <div class="col-md-8 mb-3">
                            <label for="password" class="col-form-label text-md-right">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                            
                            <div class="w-100"></div>

                            <div class="col-md-8 mb-3">
                                <label for="password-confirm" class="col-form-label text-md-right">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                            </div>
                            
                            <div class="w-100"></div>

                            <div class="col-md-8">
                                <p class="register-terms">By creating an account, you hereby agree to Gemhead's <a href="/terms" target="_blank">Terms and Conditions</a> and <a href="/privacy-policy" target="_blank">Privacy Policy</a>.</p>
                            </div>

                            <div class="col-md-6 text-center mt-3 mb-3">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
