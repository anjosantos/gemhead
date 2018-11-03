<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Gemhead</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @include('inc.imports')
</head>
<body id="page-top" class="scrollspy">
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
    <div class="main container mt-5 mb-5">
        @yield('content')
    </div>

@include('inc.footer')
@include('inc.imports-end')
</body>
</html>