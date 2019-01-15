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
                                {!! Form::label('location', 'Location (Meetups)', ['class'=>'col-form-label']) !!}
                                <div class="btn-select">
                                    <select name="cities[]" class="form-control city" id="city" multiple="multiple" required>
                                        {!! $alllocationsHtml !!}
                                    </select>
                                    <svg viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                                </div>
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
@section('additional-javascript')

<script>

    //LOCATION LOGIC
    $('#city').select2({
        placeholder: "Pick a City...",
        allowClear: true,
        multiple:true
    });

</script>
@endsection
