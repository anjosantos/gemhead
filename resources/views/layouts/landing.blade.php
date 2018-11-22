<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Primary Meta Tags -->
    <title>Gemhead — Post what you're looking for </title>
    <meta name="title" content="Gemhead — Post what you're looking for ">
    <meta name="description" content="Gemhead is a listing platform where people can post what they're looking for. We give sellers the opportunity to speak to these interested buyers, hoping to have a win-win situation for both parties.">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://metatags.io/">
    <meta property="og:title" content="Gemhead — Post what you're looking for ">
    <meta property="og:description" content="Gemhead is a listing platform where people can post what they're looking for. We give sellers the opportunity to speak to these interested buyers, hoping to have a win-win situation for both parties.">
    <meta property="og:image" content="https://metatags.io/assets/meta-tags-16a33a6a8531e519cc0936fbba0ad904e52d35f34a46c97a2c9f6f7dd7d336f2.png">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://metatags.io/">
    <meta property="twitter:title" content="Gemhead — Post what you're looking for ">
    <meta property="twitter:description" content="Gemhead is a listing platform where people can post what they're looking for. We give sellers the opportunity to speak to these interested buyers, hoping to have a win-win situation for both parties.">
    <meta property="twitter:image" content="https://metatags.io/assets/meta-tags-16a33a6a8531e519cc0936fbba0ad904e52d35f34a46c97a2c9f6f7dd7d336f2.png">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="/images/gemhead-icon.png" type="image/png">
    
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