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
    @if(isset(Auth::user()->email))
        @include('inc.nav.navbar-main')
    @else
        @include('inc.nav.navbar-landing')
    @endif
    
    @include('inc.modal')
    <div class="main container mt-4 " style="margin-bottom: 100px;">        
        <div class="row justify-content-center">
            @include('inc.messages')
            @yield('content')
        </div>
    </div>

    @include('inc.imports-end')
</body>
</html>