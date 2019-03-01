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
</head>
<body class="scrollspy">
    @include('inc.fbmessenger')
    @include('inc.mobilesort')
    <main id="main">
        @if(isset(Auth::user()->email))
            @include('inc.nav.navbar-main')
        @else
            @include('inc.nav.navbar-landing')
        @endif
        
        @include('inc.modal')
        @include('inc.alerts')
        <div class="main container mt-4 " style="margin-bottom: 100px;">        
            <div class="row justify-content-center">
                @include('inc.messages', ['layout' => "main"])
                @yield('content')
            </div>
        </div>
    </main>

    @include('inc.imports-end')
    @yield('javascript-message-counter')
    @yield('javascript-modal')
    @yield('additional-javascript')
    @if(Route::currentRouteName() == 'listing.all' || Route::currentRouteName() == 'listing.category')
        @yield('javascript-mobilesort')
    @endif
    @yield('socialshare')
</body>
</html>