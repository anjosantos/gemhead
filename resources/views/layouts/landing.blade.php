<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Basic Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @include('inc.imports')
</head>
<body>
    @if(isset(Auth::user()->email))
        @include('inc.nav.navbar-main')
    @else
        @include('inc.nav.navbar-landing')
    @endif
    <header>
        @if(Request::is('/'))
            @include('inc.hero')    
        @endif
    </header>
    <div class="main container mt-4">
        
        
        <div class="row">
            <div class="col-md-12 col-lg-12">
            
                @yield('content')
            </div>
        </div>
    </div>

@include('inc.footer')
</body>
</html>