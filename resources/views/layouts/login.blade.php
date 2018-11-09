<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Gemhead</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">    
    @include('inc.imports')
    
    @yield('additional-css')
    <!-- <link rel="stylesheet" href="/css/signin.css"> -->
</head>
@if(isset(Auth::user()->email))
    <body>
        @include('inc.nav.navbar-main')
@else
    <body class="body-login">
        @include('inc.nav.navbar-landing')
@endif
    
    @include('inc.modal')
    @include('inc.alerts')
    <div class="main container mt-4">
        <div class="row">
        
            <div class="col-lg-12">
            @include('inc.messages')
                @yield('content')
            </div>
        </div>
    </div>

    @if(Route::currentRouteName() == 'listing.show')
        @include('inc.footer')
    @endif
    @include('inc.imports-end')
    @yield('javascript-message-counter')
    @yield('javascript-modal')
    @yield('additional-javascript')
    @if(Route::currentRouteName() == 'listing.all' || Route::currentRouteName() == 'listing.category')
        @yield('javascript-mobilesort')
    @endif
</body>
</html>