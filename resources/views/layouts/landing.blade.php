<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Basic Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('inc.imports')
</head>
<body>
    @include('inc.nav.navbar-landing')
    <div class="main container mt-4">
        @if(Request::is('/'))
            @include('inc.hero')    
        @endif
        
        <div class="row">
            <div class="col-md-12 col-lg-12">
                @yield('content')
            </div>
        </div>
    </div>

@include('inc.footer')
</body>
</html>