@extends('layouts.login')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="card card-nohover mb-5">
                <div class="card-header">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h6 class="mt-2 mb-2 text-center">You are invited to be a part of</h6>
                            <h3 class="mt-2 mb-2 text-center">Gemhead Alpha Testing!</h3>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('testauth') }}">
                        @csrf

                        <div class="form-group row justify-content-center">
                        
                            <div class="w-100"></div>

                            <div class="col-md-8 mb-3">
                                <label for="password" class="col-form-label">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="col-md-8 text-center mt-4">
                                <button type="submit" class="btn btn-primary mb-3">
                                    {{ __('Start Testing') }}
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
