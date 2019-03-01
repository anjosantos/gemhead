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

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @include('inc.seo')
    <link rel="shortcut icon" href="/images/gemhead-icon.png" type="image/png">
    
    @include('inc.imports')
    
    @yield('additional-css')
</head>
<body class="scrollspy">
    @include('inc.fbmessenger')
    @if(isset(Auth::user()->email))
        @include('inc.nav.navbar-main')
    @else
        @include('inc.nav.navbar-landing')
    @endif

    @yield('content')
    

    @include('inc.footer')
    @yield('javascript-message-counter')
    @include('inc.imports-end')
    @yield('additional-javascript')
</body>
</html>