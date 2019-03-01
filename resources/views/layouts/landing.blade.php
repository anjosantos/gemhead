<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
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
</head>
<body id="page-top" class="scrollspy">
    @include('inc.fbmessenger')
    @if(isset(Auth::user()->email))
        @include('inc.nav.navbar-main')
    @else
        @include('inc.nav.navbar-landing')
    @endif
    <header>
        @include('inc.hero')    
    </header>
    <div class="main container mt-5 mb-5">
        @yield('content')
    </div>

    @include('inc.footer')
    @include('inc.imports-end')
</body>
</html>