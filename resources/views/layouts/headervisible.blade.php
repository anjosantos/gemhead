<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-132209050-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-132209050-1');
    </script>
        
    @include('inc.seo')
    <link rel="shortcut icon" href="/images/gemhead-icon.png" type="image/png">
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
    @include('inc.fbmessenger')
    @include('inc.mobilesort')
    @include('inc.modal')
    @include('inc.alerts')
    @include('inc.messages', ['layout' => "login"])
    @yield('content')

    @if(Route::currentRouteName() == 'listing.show' || Route::currentRouteName() == 'message.create')
        @include('inc.footer')
    @endif
    @include('inc.imports-end')
    @yield('javascript-message-counter')
    @yield('javascript-modal')
    @yield('additional-javascript')
    @if(Route::currentRouteName() == 'listing.all' || Route::currentRouteName() == 'listing.category')
        @yield('javascript-mobilesort')
    @endif

    @include('inc.footer')
    @yield('javascript-message-counter')
    @include('inc.imports-end')
    @yield('additional-javascript')
    @yield('socialshare')
</body>
</body>
</html>